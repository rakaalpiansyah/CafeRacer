<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    // Relasi balik ke Order (Opsional tapi bagus)
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    
    // Relasi ke Product (Agar bisa ambil nama/gambar produk)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}