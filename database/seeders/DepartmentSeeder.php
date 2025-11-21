<?php

namespace Database\Seeders;
use App\Models\HR\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run()
    {
        $departments = [
            'Human Resources',
            'IT',
            'Sales',
            'Finance',
            'Marketing',
            'Operations'
        ];

        foreach ($departments as $dept) {
            Department::create(['name' => $dept]);
        }
    }
}
