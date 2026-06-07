<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop', 'price' => 2500000],
            ['name' => 'Mouse', 'price' => 50000],
            ['name' => 'Keyboard', 'price' => 120000],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
