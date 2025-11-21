<?php

namespace Database\Seeders;
use App\Models\Inventory\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run()
    {
        Supplier::create([
            'name' => 'Tech Solutions Pvt Ltd',
            'phone' => '9876543210',
            'email' => 'tech@suppliers.com',
            'address' => 'Delhi'
        ]);

        Supplier::create([
            'name' => 'OfficeMart',
            'phone' => '9823456711',
            'email' => 'office@suppliers.com',
            'address' => 'Mumbai'
        ]);
    }
}
