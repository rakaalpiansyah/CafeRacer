<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;

class OrderSuccess extends Component
{
    public Order $order; // Laravel otomatis handle ID lewat sini

    public function mount(Order $order)
    {
        $this->order = $order;
    }

    // --- FUNGSI BARU UNTUK POLLING ---
    // Fungsi ini dipanggil oleh wire:poll di frontend setiap beberapa detik
    public function refreshOrderData()
    {
        // Perintah ini memaksa Livewire mengambil data terbaru dari Database
        // (Misal: status berubah dari 'pending' ke 'paid' oleh kasir)
        $this->order->refresh(); 
    }

    public function cancelOrder()
    {
        // Cek dulu: Hanya boleh batal kalau status masih 'pending'
        if ($this->order->status === 'pending') {
            $this->order->update(['status' => 'cancelled']);
            
            // Refresh agar tampilan langsung berubah
            $this->refreshOrderData(); 
            
            // Opsional: Kirim notifikasi flash message
            session()->flash('error', 'Pesanan berhasil dibatalkan.');
        }
    }

    public function render()
    {
        // Logika Status untuk Tampilan
        $statusInfo = match($this->order->status) {
            'pending' => [
                'label' => 'Menunggu Pembayaran',
                'desc'  => 'Mohon selesaikan pembayaran di kasir',
                'color' => 'bg-yellow-500', 
                'icon'  => 'clock',
            ],
            'paid' => [
                'label' => 'Pesanan Diterima',
                'desc'  => 'Dapur sedang menyiapkan pesananmu',
                'color' => 'bg-blue-600', 
                'icon'  => 'fire',
            ],
            // Tambahan status cooking jika ada
            'cooking' => [
                'label' => 'Sedang Dimasak',
                'desc'  => 'Chef kami sedang meracik pesananmu',
                'color' => 'bg-orange-500',
                'icon'  => 'fire',
            ],
            'completed' => [
                'label' => 'Pesanan Selesai',
                'desc'  => 'Selamat menikmati hidangan!',
                'color' => 'bg-green-600', 
                'icon'  => 'check',
            ],
            'cancelled' => [
                'label' => 'Pesanan Dibatalkan',
                'desc'  => 'Mohon maaf, pesanan ini dibatalkan.',
                'color' => 'bg-red-600', 
                'icon'  => 'x',
            ],
            default => [
                'label' => 'Status: ' . ucfirst($this->order->status),
                'desc'  => 'Memproses pesanan...',
                'color' => 'bg-gray-500',
                'icon'  => 'clock',
            ]
        };

        return view('livewire.order-success', [
            'statusInfo' => $statusInfo
        ]);
    }
}