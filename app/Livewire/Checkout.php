<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;
use Illuminate\Support\Facades\Log; // Gunakan Facade Log yang benar

class Checkout extends Component
{
    public $customer_name;
    public $table_number;
    public $payment_method = 'cash'; 
    public $cart = [];
    public $products = [];
    
    public $snapToken = null;

    public function mount()
    {
        $this->cart = Session::get('cart', []);
        if(empty($this->cart)) {
            return redirect()->route('home');
        }
        $this->products = Product::whereIn('id', array_keys($this->cart))->get();
    }

    public function getTotalPrice()
    {
        $total = 0;
        foreach($this->products as $product) {
            $total += $product->price * $this->cart[$product->id];
        }
        return $total;
    }

    public function process()
    {
        $this->validate([
            'customer_name' => 'required|min:3',
            'table_number' => 'required|integer|min:1|max:15',
            'payment_method' => 'required',
        ]);

        // Gunakan transaction agar data konsisten
        $transactionResult = DB::transaction(function () {
            
            // 1. Simpan Data Order (Dapatkan ID Database Dulu)
            $order = Order::create([
                'customer_name' => $this->customer_name,
                'table_number' => $this->table_number,
                'total_price' => $this->getTotalPrice(),
                'status' => 'pending',
                'payment_method' => $this->payment_method,
            ]);

            // 2. Simpan Item Order
            foreach($this->products as $product) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $this->cart[$product->id],
                    'unit_price' => $product->price,
                    'subtotal' => $product->price * $this->cart[$product->id],
                ]);
            }

            // Simpan ID order di session untuk halaman sukses/pending
            Session::put('active_order_id', $order->id);

            // 3. LOGIKA PEMBAYARAN
            if ($this->payment_method == 'cash') {
                Session::forget('cart');
                return redirect()->route('order.success', $order->id);

            } else {
                // === LOGIKA MIDTRANS ===
                
                // Load konfigurasi
                Config::$serverKey = config('services.midtrans.server_key');
                Config::$isProduction = config('services.midtrans.is_production');
                Config::$isSanitized = true;
                Config::$is3ds = true;

                // --- FORMULA ID UNIK ---
                // Format: ID_ASLI-TIMESTAMP (Contoh: 15-1709876543)
                // Ini penting agar Midtrans menerima order baru walau ID database sama (saat testing)
                // Dan controller nanti bisa memecah string ini untuk mengambil ID aslinya.
                $customOrderId = $order->id . '-' . time();

                $params = [
                    'transaction_details' => [
                        'order_id' => $customOrderId, // Gunakan ID Unik
                        'gross_amount' => (int) $this->getTotalPrice(),
                    ],
                    'customer_details' => [
                        'first_name' => $this->customer_name,
                    ],
                    // --- ATUR REDIRECT URL ---
                    // Agar user tidak nyasar ke example.com setelah bayar
                    'callbacks' => [
                        'finish' => route('order.success', $order->id)
                    ]
                ];

                try {
                    // Request Snap Token
                    $this->snapToken = Snap::getSnapToken($params);
                    
                    // Simpan token ke database
                    $order->snap_token = $this->snapToken;
                    $order->save();

                    // Kirim event ke frontend untuk buka popup
                    $this->dispatch('snap-token-generated', token: $this->snapToken, orderId: $order->id);
                    
                    // Return null agar tidak refresh halaman
                    return null;

                } catch (\Exception $e) {
                    Log::error('Midtrans Error: ' . $e->getMessage());
                    session()->flash('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
                    return null;
                }
            }
        });

        // Redirect jika cash (hasil return transaction bukan null)
        if ($transactionResult) {
            return $transactionResult;
        }
    }

    public function render()
    {
        return view('livewire.checkout');
    }
}