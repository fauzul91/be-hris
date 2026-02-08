<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Services\PayrollService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PayrollController extends Controller
{
    use ApiResponse;

    protected $payrollService;

    public function __construct(PayrollService $payrollService)
    {
        $this->payrollService = $payrollService;
    }

    public function index(Request $request)
    {
        $employeeId = $request->get('employee_id');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        if ($employeeId) {
            $payrolls = $this->payrollService->getEmployeePayrolls($employeeId);
        } elseif ($startDate && $endDate) {
            $payrolls = $this->payrollService->getPayrollsByPeriod(
                Carbon::parse($startDate),
                Carbon::parse($endDate)
            );
        } else {
            $payrolls = Payroll::with(['employee.user'])->paginate(15);
        }

        return $this->sendSuccess($payrolls, 'Payrolls retrieved successfully');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after:period_start',
            'basic_salary' => 'required|numeric|min:0',
        ]);

        $payroll = $this->payrollService->createPayroll($validated['employee_id'], $validated);
        return $this->sendSuccess($payroll, 'Payroll created successfully', 201);
    }

    public function show(Payroll $payroll)
    {
        $payroll = $this->payrollService->getPayrollById($payroll->id);
        return $this->sendSuccess($payroll, 'Payroll retrieved successfully');
    }

    public function addComponent(Request $request, Payroll $payroll)
    {
        $validated = $request->validate([
            'component_name' => 'required|string',
            'component_type' => 'required|in:earning,deduction',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $component = $this->payrollService->addPayrollComponent($payroll->id, $validated);
        return $this->sendSuccess($component, 'Component added successfully', 201);
    }

    public function calculate(Payroll $payroll)
    {
        try {
            $calculated = $this->payrollService->calculatePayroll($payroll->id);
            return $this->sendSuccess($calculated, 'Payroll calculated successfully');
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), 400);
        }
    }

    public function approve(Payroll $payroll)
    {
        try {
            $approved = $this->payrollService->approvePayroll($payroll->id);
            return $this->sendSuccess($approved, 'Payroll approved successfully');
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), 400);
        }
    }

    public function processPay(Payroll $payroll)
    {
        try {
            $paid = $this->payrollService->processPay($payroll->id);
            return $this->sendSuccess($paid, 'Payroll paid successfully');
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), 400);
        }
    }

    public function generateSlip(Payroll $payroll)
    {
        try {
            $slip = $this->payrollService->generatePayrollSlip($payroll->id);
            return $this->sendSuccess($slip, 'Payroll slip generated successfully');
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), 400);
        }
    }

    public function destroy(Payroll $payroll)
    {
        $deleted = $this->payrollService->deletePayroll($payroll->id);
        if ($deleted) {
            return $this->sendSuccess([], 'Payroll deleted successfully');
        }
        return $this->sendError('Failed to delete payroll', 400);
    }

    public function createMonthly(Request $request)
    {
        $validated = $request->validate([
            'month' => 'required|int|between:1,12',
            'year' => 'required|int',
        ]);

        try {
            $payrolls = $this->payrollService->createMonthlyPayrollForAllEmployees(
                $validated['month'],
                $validated['year']
            );
            return $this->sendSuccess([
                'count' => $payrolls->count(),
                'payrolls' => $payrolls,
            ], 'Monthly payrolls created successfully', 201);
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), 400);
        }
    }
}
