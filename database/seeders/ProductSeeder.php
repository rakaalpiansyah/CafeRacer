<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil kategori berdasarkan nama
        $kopi       = Category::where('name', 'Kopi')->first();
        $nonKopi    = Category::where('name', 'Non-Kopi')->first();
        $makanan    = Category::where('name', 'Makanan')->first();

        // Pastikan kategori ada
        if (!$kopi || !$nonKopi || !$makanan) {
            dd("Kategori belum tersedia. Jalankan CategorySeeder dulu.");
        }

        $products = [
            [
                'category_id' => $kopi->id,
                'name'        => 'Cappuccino',
                'description' => 'Espresso dengan susu steamed dan foam lembut',
                'price'       => 22000,
                'image'       => 'products/01KBTBJC18PMZW2CGVF6MBD5N9.jpg',
                'is_available' => true,
            ],
            [
                'category_id' => $kopi->id,
                'name'        => 'Caramel Latte',
                'description' => 'Latte dengan sirup caramel premium',
                'price'       => 22000,
                'image'       => 'products/01KBTBRXN6A9038QPC366PC6FW.jpg',
                'is_available' => true,
            ],
            [
                'category_id' => $kopi->id,
                'name'        => 'Espresso',
                'description' => 'Single shot espresso kuat dan rich',
                'price'       => 18000,
                'image'       => 'products/01KBTCQ8PXX9VS00ZCT5EVDV3F.jpg',
                'is_available' => true,
            ],
            [
                'category_id' => $nonKopi->id,
                'name'        => 'Matcha Latte',
                'description' => 'Matcha Jepang premium dengan susu',
                'price'       => 22000,
                'image'       => 'products/01KBTBXFQQWEKE3YHGQWKFANY3.jpg',
                'is_available' => true,
            ],
            [
                'category_id' => $nonKopi->id,
                'name'        => 'Chocolate Milkshake',
                'description' => 'Milkshake cokelat creamy dengan whipped cream',
                'price'       => 25000,
                'image'       => 'products/01KBTCJ04Z979C9KP5MS6PYKN9.jpg',
                'is_available' => true,
            ],
            [
                'category_id' => $makanan->id,
                'name'        => 'Chocolate Chip Cookies',
                'description' => 'Cookies cokelat homemade yang lembut',
                'price'       => 12000,
                'image'       => 'products/01KBTCMHHG6JVXDDZKTP79000C.jpg',
                'is_available' => true,
            ],
            [
                'category_id' => $makanan->id,
                'name'        => 'Croissant',
                'description' => 'Croissant butter segar dan renyah',
                'price'       => 20000,
                'image'       => 'products/01KBTC2T934FVX7516Q4QZDBP6.jpg',
                'is_available' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
