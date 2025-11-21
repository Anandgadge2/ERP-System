<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Inventory\Product;
use App\Models\Sales\Customer;
use App\Models\Sales\Order;
use App\Models\Sales\Sale;

class ERPSeeder extends Seeder
{
    public function run(): void
    {
        // Products
        Product::insert([
            [
                'name' => 'Laptop',
                'category_id' => 1,
                'supplier_id' => 1,
                'quantity' => 50,
                'buy_price' => 40000,
                'sell_price' => 55000
            ],
            [
                'name' => 'Printer',
                'category_id' => 1,
                'supplier_id' => 1,
                'quantity' => 20,
                'buy_price' => 10000,
                'sell_price' => 15000
            ],
            [
                'name' => 'Desk',
                'category_id' => 2,
                'supplier_id' => 2,
                'quantity' => 30,
                'buy_price' => 4000,
                'sell_price' => 7000
            ],
            [
                'name' => 'Chair',
                'category_id' => 2,
                'supplier_id' => 2,
                'quantity' => 40,
                'buy_price' => 1500,
                'sell_price' => 3000
            ],
        ]);

        // Customers
        Customer::insert([
            [
                'name' => 'Rahul',
                'phone' => '9999999999',
                'email' => 'rahul@gmail.com'
            ],
            [
                'name' => 'Ankit',
                'phone' => '8888888888',
                'email' => 'ankit@gmail.com'
            ]
        ]);

        // Orders
        Order::insert([
            [
                'name' => 'Online Order',
                'amount' => 15000
            ],
            [
                'name' => 'Direct Order',
                'amount' => 8000
            ]
        ]);

        // Sales
        Sale::insert([
            [
                'customer_id' => 1,
                'total' => 20000
            ],
            [
                'customer_id' => 2,
                'total' => 9000
            ]
        ]);
    }
}
