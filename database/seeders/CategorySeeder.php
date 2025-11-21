<?php
namespace Database\Seeders;
use App\Models\Inventory\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            'Electronics',
            'Furniture',
            'Office Supplies',
            'Accessories'
        ];

        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }
    }
}
