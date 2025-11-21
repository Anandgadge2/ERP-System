<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HR\Employee;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        Employee::insert([
            [
                'name' => 'Rahul Sharma',
                'email' => 'rahul@erp.com',
                'phone' => '9991112222',
                'department_id' => 1,
                'designation_id' => 1,
                'salary' => 60000
            ],
            [
                'name' => 'Ankit Verma',
                'email' => 'ankit@erp.com',
                'phone' => '8882223333',
                'department_id' => 2,
                'designation_id' => 2,
                'salary' => 80000
            ],
            [
                'name' => 'Priya Singh',
                'email' => 'priya@erp.com',
                'phone' => '7773334444',
                'department_id' => 3,
                'designation_id' => 3,
                'salary' => 55000
            ],
            [
                'name' => 'Aman Khan',
                'email' => 'aman@erp.com',
                'phone' => '6664445555',
                'department_id' => 4,
                'designation_id' => 4,
                'salary' => 50000
            ],
        ]);
    }
}
