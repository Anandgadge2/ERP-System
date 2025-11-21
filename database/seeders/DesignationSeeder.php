<?php

namespace Database\Seeders;
use App\Models\HR\Designation;
use Illuminate\Database\Seeder;

class DesignationSeeder extends Seeder
{
    public function run()
    {
        Designation::create(['title' => 'HR Manager', 'department_id' => 1]);
        Designation::create(['title' => 'HR Executive', 'department_id' => 1]);

        Designation::create(['title' => 'Software Developer', 'department_id' => 2]);
        Designation::create(['title' => 'System Admin', 'department_id' => 2]);

        Designation::create(['title' => 'Sales Manager', 'department_id' => 3]);
        Designation::create(['title' => 'Sales Executive', 'department_id' => 3]);

        Designation::create(['title' => 'Accountant', 'department_id' => 4]);
        Designation::create(['title' => 'Financial Analyst', 'department_id' => 4]);

        Designation::create(['title' => 'Digital Marketer', 'department_id' => 5]);
    }
}
