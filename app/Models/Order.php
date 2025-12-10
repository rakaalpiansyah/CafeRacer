<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Pastikan snap_token ada disini
    protected $fillable = [
        'customer_name',
        'table_number',
        'total_price',
        'status',
        'payment_method',
        'snap_token', // <--- WAJIB DITAMBAH
    ];
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}