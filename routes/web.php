<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;
use App\Livewire\Checkout;
use App\Livewire\OrderSuccess;
use App\Http\Controllers\MidtransController;

// --- 1. Route Webhook Midtrans (WAJIB POST) ---
// Route ini yang dipanggil oleh bot Midtrans untuk update status jadi 'Paid'

// Method harus POST (karena Midtrans mengirim via POST)
Route::post('midtrans/callback', [MidtransController::class, 'callback']);
// --- 2. Halaman Utama ---
Route::get('/', Home::class)->name('home');

// --- 3. Halaman Checkout ---
Route::get('/checkout', Checkout::class)->name('checkout');

// --- 4. Halaman Sukses ---
// Hapus salah satu route yang duplikat. 
// Kita pakai format ini agar sesuai dengan Javascript: /order/success/{id}
Route::get('/order/success/{order}', OrderSuccess::class)->name('order.success');