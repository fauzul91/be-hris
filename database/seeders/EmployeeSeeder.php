<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $departments = ['IT', 'HR', 'Finance', 'Operations', 'Marketing', 'Sales'];
        $positions = ['Manager', 'Senior Staff', 'Staff', 'Intern', 'Developer', 'Analyst'];

        for ($i = 1; $i <= 20; $i++) {
            $user = User::firstOrCreate(
                ['email' => "employee{$i}@hris.test"],
                [
                    'name' => "Employee {$i}",
                    'password' => bcrypt('password'),
                ]
            );

            if (!$user->hasRole('employee')) {
                $user->assignRole('employee');
            }

            Employee::create([
                'user_id' => $user->id,
                'employee_id' => 'EMP' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'phone' => '0812345678' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'address' => "Address {$i}, Jakarta",
                'department' => $departments[($i - 1) % count($departments)],
                'position' => $positions[($i - 1) % count($positions)],
                'salary' => (5 + $i) * 1000000,
                'allowance' => 1000000,
                'status' => 'active',
                'hired_date' => now()->subMonths($i),
                'notes' => "Sample employee #{$i}",
            ]);
        }
    }
}
