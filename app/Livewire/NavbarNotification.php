<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Session;

class NavbarNotification extends Component
{
    public $orderStatus = null;
    public $orderId = null;
    public $customerName = null; // <--- 1. TAMBAHKAN INI
    public $hasNotification = false;

    public function mount()
    {
        $this->checkOrderStatus();
    }

    public function checkOrderStatus()
    {
        $this->orderId = Session::get('active_order_id');

        if ($this->orderId) {
            $order = Order::find($this->orderId);

            if ($order) {
                // <--- 2. AMBIL NAMA CUSTOMER DI SINI
                $this->customerName = $order->customer_name; 

                if (!in_array($order->status, ['completed', 'cancelled'])) {
                    $this->hasNotification = true;
                    $this->orderStatus = $this->getReadableStatus($order->status);
                } else {
                    $this->hasNotification = false;
                    $this->orderStatus = $this->getReadableStatus($order->status);
                }
            } else {
                $this->resetNotification();
            }
        } else {
            $this->resetNotification();
        }
    }

    public function resetNotification()
    {
        $this->hasNotification = false;
        $this->customerName = null; // Reset nama juga
    }

    public function getReadableStatus($status)
    {
        return match ($status) {
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Pesanan Diterima',
            'cooking' => 'Sedang Dimasak',
            'ready' => 'Siap Diantar',
            'completed' => 'Selesai',
            default => ucfirst($status),
        };
    }

    public function render()
    {
        return view('livewire.navbar-notification');
    }
}