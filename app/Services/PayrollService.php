<?php

namespace App\Services;

use App\Models\Payroll;
use App\Models\PayrollDetail;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class PayrollService
{
    /**
     * Create payroll for employee
     */
    public function createPayroll(int $employeeId, array $data): Payroll
    {
        $data['status'] = 'draft';
        return Payroll::create($data);
    }

    /**
     * Add payroll component (detail)
     */
    public function addPayrollComponent(int $payrollId, array $data): PayrollDetail
    {
        return PayrollDetail::create(array_merge($data, ['payroll_id' => $payrollId]));
    }

    /**
     * Calculate payroll automatically
     */
    public function calculatePayroll(int $payrollId): Payroll
    {
        $payroll = Payroll::with('details')->find($payrollId);

        if (!$payroll) {
            throw new \Exception('Payroll not found');
        }

        $basicSalary = $payroll->basic_salary;
        $totalEarnings = $basicSalary;
        $totalDeductions = 0;

        // Calculate earnings and deductions from details
        foreach ($payroll->details as $detail) {
            if ($detail->component_type === 'earning') {
                $totalEarnings += $detail->amount;
            } else {
                $totalDeductions += $detail->amount;
            }
        }

        $payroll->gross_salary = $totalEarnings;
        $payroll->total_deduction = $totalDeductions;
        $payroll->net_salary = $totalEarnings - $totalDeductions;
        $payroll->status = 'calculated';
        $payroll->save();

        return $payroll;
    }

    /**
     * Approve payroll
     */
    public function approvePayroll(int $payrollId): Payroll
    {
        $payroll = Payroll::find($payrollId);
        if (!$payroll) {
            throw new \Exception('Payroll not found');
        }

        $payroll->status = 'approved';
        $payroll->save();

        return $payroll;
    }

    /**
     * Process payment
     */
    public function processPay(int $payrollId): Payroll
    {
        $payroll = Payroll::find($payrollId);
        if (!$payroll) {
            throw new \Exception('Payroll not found');
        }

        $payroll->markAsPaid();
        return $payroll;
    }

    /**
     * Get payroll by ID
     */
    public function getPayrollById(int $id): ?Payroll
    {
        return Payroll::with(['employee', 'details'])->find($id);
    }

    /**
     * Get payrolls for employee
     */
    public function getEmployeePayrolls(int $employeeId)
    {
        return Payroll::where('employee_id', $employeeId)
            ->with('details')
            ->orderBy('period_start', 'desc')
            ->paginate(10);
    }

    /**
     * Get payrolls by period
     */
    public function getPayrollsByPeriod(Carbon $startDate, Carbon $endDate)
    {
        return Payroll::whereBetween('period_start', [$startDate, $endDate])
            ->with(['employee'])
            ->orderBy('period_start', 'desc')
            ->paginate(15);
    }

    /**
     * Generate payroll slip
     */
    public function generatePayrollSlip(int $payrollId): array
    {
        $payroll = $this->getPayrollById($payrollId);

        if (!$payroll) {
            throw new \Exception('Payroll not found');
        }

        return [
            'employee_name' => $payroll->employee->user->name,
            'employee_id' => $payroll->employee->employee_id,
            'position' => $payroll->employee->position,
            'department' => $payroll->employee->department,
            'period' => $payroll->period_start->format('M Y') . ' - ' . $payroll->period_end->format('M Y'),
            'basic_salary' => $payroll->basic_salary,
            'gross_salary' => $payroll->gross_salary,
            'total_deduction' => $payroll->total_deduction,
            'net_salary' => $payroll->net_salary,
            'components' => $payroll->details,
            'paid_date' => $payroll->paid_date,
        ];
    }

    /**
     * Get total payroll amount for period
     */
    public function getTotalPayrollAmount(Carbon $startDate, Carbon $endDate): float
    {
        return Payroll::whereBetween('period_start', [$startDate, $endDate])
            ->where('status', 'paid')
            ->sum('net_salary');
    }

    /**
     * Create monthly payroll for all employees
     */
    public function createMonthlyPayrollForAllEmployees(int $month, int $year): Collection
    {
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $employees = Employee::where('status', 'active')->get();
        $payrolls = collect();

        foreach ($employees as $employee) {
            $payroll = Payroll::create([
                'employee_id' => $employee->id,
                'period_start' => $startDate,
                'period_end' => $endDate,
                'basic_salary' => $employee->salary,
                'status' => 'draft',
            ]);

            // Add allowance if exists
            if ($employee->allowance > 0) {
                $this->addPayrollComponent($payroll->id, [
                    'component_name' => 'Tunjangan',
                    'component_type' => 'earning',
                    'amount' => $employee->allowance,
                ]);
            }

            $payrolls->push($payroll);
        }

        return $payrolls;
    }

    /**
     * Delete payroll
     */
    public function deletePayroll(int $id): bool
    {
        $payroll = Payroll::find($id);
        return $payroll ? $payroll->delete() : false;
    }
}
