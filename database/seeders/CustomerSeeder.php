<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sales\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'name' => 'Arjun Patel',
            'phone' => '9123456789',
            'email' => 'arjun@gmail.com',
        ]);

        Customer::create([
            'name' => 'Neha Kapoor',
            'phone' => '9988776655',
            'email' => 'neha@gmail.com',
        ]);

        Customer::create([
            'name' => 'Vikram Singh',
            'phone' => '9090909090',
            'email' => 'vikram@gmail.com',
        ]);
    }
}
