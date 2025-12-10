<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Kopi',
                'icon' => null, // bisa diupload nanti lewat Filament
            ],
            [
                'name' => 'Non-Kopi',
                'icon' => null,
            ],
            [
                'name' => 'Makanan',
                'icon' => null,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
