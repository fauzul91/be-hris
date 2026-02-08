<?php

namespace Database\Seeders;

use App\Models\Payroll;
use App\Models\PayrollDetail;
use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PayrollSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $employees = Employee::where('status', 'active')->get();

        for ($monthOffset = 2; $monthOffset >= 0; $monthOffset--) {
            $date = now()->subMonths($monthOffset);
            $startDate = $date->copy()->startOfMonth();
            $endDate = $date->copy()->endOfMonth();

            foreach ($employees as $employee) {
                $payroll = Payroll::create([
                    'employee_id' => $employee->id,
                    'period_start' => $startDate,
                    'period_end' => $endDate,
                    'basic_salary' => $employee->salary,
                    'status' => 'draft',
                ]);

                PayrollDetail::create([
                    'payroll_id' => $payroll->id,
                    'component_name' => 'Gaji Pokok',
                    'component_type' => 'earning',
                    'amount' => $employee->salary,
                ]);

                PayrollDetail::create([
                    'payroll_id' => $payroll->id,
                    'component_name' => 'Tunjangan',
                    'component_type' => 'earning',
                    'amount' => $employee->allowance,
                ]);

                PayrollDetail::create([
                    'payroll_id' => $payroll->id,
                    'component_name' => 'Pajak Penghasilan',
                    'component_type' => 'deduction',
                    'amount' => ($employee->salary + $employee->allowance) * 0.05,
                ]);

                PayrollDetail::create([
                    'payroll_id' => $payroll->id,
                    'component_name' => 'Asuransi',
                    'component_type' => 'deduction',
                    'amount' => ($employee->salary + $employee->allowance) * 0.02,
                ]);

                $grossSalary = $employee->salary + $employee->allowance;
                $deductions = ($grossSalary * 0.05) + ($grossSalary * 0.02);

                $payroll->update([
                    'basic_salary' => $employee->salary,
                    'gross_salary' => $grossSalary,
                    'total_deduction' => $deductions,
                    'net_salary' => $grossSalary - $deductions,
                    'status' => 'calculated',
                ]);

                if ($monthOffset > 0) {
                    $payroll->update([
                        'status' => 'paid',
                        'paid_date' => $endDate->addDays(3),
                    ]);
                }
            }
        }
    }
}
