<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Laptop',
            'price' => 1200,
            'stock_quantity' => 10,
        ]);

        Product::create([
            'name' => 'Phone',
            'price' => 700,
            'stock_quantity' => 20,
        ]);

        Product::create([
            'name' => 'Headphones',
            'price' => 150,
            'stock_quantity' => 30,
        ]);
    }
}
