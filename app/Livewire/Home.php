<?php

// app/Livewire/Home.php
namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Illuminate\Support\Facades\Session;

class Home extends Component
{
    public $activeCategory = 'all';
    public $cart = [];

    public function mount()
    {
        $this->cart = Session::get('cart', []);
    }

    public function addToCart($productId)
    {
        if (isset($this->cart[$productId])) {
            $this->cart[$productId]++;
        } else {
            $this->cart[$productId] = 1;
        }
        $this->saveCart();
    }

    public function removeFromCart($productId)
    {
        if (isset($this->cart[$productId])) {
            if ($this->cart[$productId] > 1) {
                $this->cart[$productId]--;
            } else {
                unset($this->cart[$productId]);
            }
            $this->saveCart();
        }
    }

    public function saveCart()
    {
        Session::put('cart', $this->cart);
    }

    public function getTotalItems()
    {
        return array_sum($this->cart);
    }

    public function render()
    {
        $categories = Category::all();
        $products = Product::where('is_available', true)
            ->when($this->activeCategory != 'all', function($q) {
                $q->where('category_id', $this->activeCategory);
            })->get();

        return view('livewire.home', [
            'categories' => $categories,
            'products' => $products
        ]);
    }
}