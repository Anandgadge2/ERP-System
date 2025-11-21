<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles safely (no duplicates)
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $hr = Role::firstOrCreate(['name' => 'HR']);
        $accountant = Role::firstOrCreate(['name' => 'Accountant']);
        $employee = Role::firstOrCreate(['name' => 'Employee']);

        // Make first user Super Admin
        $user = User::find(1);

        if ($user && !$user->hasRole('Super Admin')) {
            $user->assignRole($superAdmin);
        }
    }
}
