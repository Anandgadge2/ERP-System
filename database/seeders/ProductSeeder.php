<?php

namespace Database\Seeders;
use App\Models\Inventory\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'name' => 'Laptop',
            'category_id' => 1,
            'supplier_id' => 1,
            'quantity' => 20,
            'buy_price' => 40000,
            'sell_price' => 55000
        ]);

        Product::create([
            'name' => 'Office Chair',
            'category_id' => 2,
            'supplier_id' => 2,
            'quantity' => 35,
            'buy_price' => 2000,
            'sell_price' => 3500
        ]);

        Product::create([
            'name' => 'Printer',
            'category_id' => 1,
            'supplier_id' => 1,
            'quantity' => 10,
            'buy_price' => 15000,
            'sell_price' => 20000
        ]);

        Product::create([
            'name' => 'Notebook Pack',
            'category_id' => 3,
            'supplier_id' => 2,
            'quantity' => 100,
            'buy_price' => 50,
            'sell_price' => 120
        ]);
    }
}
