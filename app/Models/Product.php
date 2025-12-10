<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // <-- Tambahkan import ini

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'category_id',
        'is_available',
    ];

    // ... codingan category() Anda yang sudah ada ...
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // === TAMBAHKAN INI AGAR ERROR HILANG ===
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}