<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sales\Order;

class OrderSeeder extends Seeder
{
    public function run()
    {
        Order::insert([
            [
                'customer_name' => 'Rahul',
                'product_name' => 'Laptop',
                'quantity' => 1,
                'amount' => 55000,
                'status' => 'Completed'
            ],
            [
                'customer_name' => 'Ankit',
                'product_name' => 'Chair',
                'quantity' => 2,
                'amount' => 6000,
                'status' => 'Pending'
            ]
        ]);
    }
}
