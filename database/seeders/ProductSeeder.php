<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([
            [
                'name' => 'Vitamin C',
                'price' => 25000,
                'stock' => 50,
                'description' => 'Vitamin untuk menjaga daya tahan tubuh.',
                'image' => 'vitamin_c.jpg'
            ],
            [
                'name' => 'Whey Protein',
                'price' => 180000,
                'stock' => 20,
                'description' => 'Suplemen untuk menambah massa otot.',
                'image' => 'whey.jpg'
            ]
        ]);
    }
}
