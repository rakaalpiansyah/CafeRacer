<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Midtrans\Config; // Kita tetap butuh Config
// use Midtrans\Notification; // <--- HAPUS ATAU KOMENTARI INI
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    public function callback(Request $request)
    {
        // 1. Konfigurasi
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // --- PERUBAHAN DI SINI ---
        // Kita tidak pakai 'new Notification()' karena sering error di local.
        // Kita pakai $request bawaan Laravel.
        
        $payload = $request->all();
        Log::info("Midtrans Masuk (Payload):", $payload); // Debugging

        // Ambil data langsung dari $request
        $midtransOrderId = $request->order_id;
        $transaction = $request->transaction_status;
        $type = $request->payment_type;
        $fraud = $request->fraud_status;

        // Validasi Sederhana: Kalau ID tidak ada, berarti bukan notifikasi Midtrans
        if (!$midtransOrderId) {
             return response()->json(['message' => 'Invalid Notification: No Order ID'], 400);
        }

        // 2. Pencarian Order (Sama seperti sebelumnya)
        $parts = explode('-', $midtransOrderId);
        $realOrderId = $parts[0]; 
        
        $order = null;
        if (is_numeric($realOrderId)) {
             $order = Order::withoutGlobalScopes()->where('id', $realOrderId)->lockForUpdate()->first();
        }

        if (!$order) {
            $order = Order::withoutGlobalScopes()
                          ->where('snap_token', $midtransOrderId)
                          ->orWhere('snap_token', $request->token) // $request support ini
                          ->lockForUpdate()
                          ->first();
        }

        if (!$order) {
            Log::error("Midtrans: Order tidak ditemukan! ID: $midtransOrderId");
            return response()->json(['message' => 'Order Not Found'], 200);
        }

        // 3. Cek Status Lama
        if ($order->status == 'paid' || $order->status == 'success') {
            return response()->json(['message' => 'Order already paid, status locked.']);
        }

        // 4. Mapping Status Baru
        $newStatus = null;

        if ($transaction == 'capture') {
            if ($type == 'credit_card') {
                if ($fraud == 'challenge') {
                    $newStatus = 'pending';
                } else {
                    $newStatus = 'paid';
                }
            }
        } else if ($transaction == 'settlement') {
            $newStatus = 'paid'; 
        } else if ($transaction == 'pending') {
            $newStatus = null; // Jangan ubah
        } else if ($transaction == 'deny') {
            $newStatus = 'cancelled';
        } else if ($transaction == 'expire') {
            $newStatus = 'cancelled';
        } else if ($transaction == 'cancel') {
            $newStatus = 'cancelled';
        }

        // 5. Simpan
        if ($newStatus) {
            $order->update(['status' => $newStatus]);
            Log::info("Order ID {$order->id} updated to: $newStatus");
        }

        return response()->json(['message' => 'Notification handled']);
    }
}