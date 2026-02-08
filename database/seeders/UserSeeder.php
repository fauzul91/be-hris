<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'api',
        ]);

        $employeeRole = Role::firstOrCreate([
            'name' => 'employee',
            'guard_name' => 'api',
        ]);

        // Create 5 Admin Accounts
        for ($i = 1; $i <= 5; $i++) {
            $admin = User::create([
                'name' => "Admin {$i}",
                'email' => "admin{$i}@gmail.com",
                'password' => Hash::make('password123'),
            ]);

            $admin->assignRole($adminRole);
        }

        // Create 5 Employee Accounts
        for ($i = 1; $i <= 5; $i++) {
            $employee = User::create([
                'name' => "Employee {$i}",
                'email' => "employee{$i}@gmail.com",
                'password' => Hash::make('password123'),
            ]);

            $employee->assignRole($employeeRole);
        }
    }
}
