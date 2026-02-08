<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Services\EmployeeService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EmployeeController extends Controller
{
    use ApiResponse;

    protected $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $employees = $this->employeeService->getAllEmployees($perPage);
        return $this->sendSuccess($employees, 'Employees retrieved successfully');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:employees',
            'employee_id' => 'required|unique:employees',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'department' => 'nullable|string',
            'position' => 'nullable|string',
            'salary' => 'required|numeric|min:0',
            'allowance' => 'nullable|numeric|min:0',
            'status' => 'in:active,inactive,on_leave,resigned',
            'hired_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $employee = $this->employeeService->createEmployee($validated);
        return $this->sendSuccess($employee, 'Employee created successfully', 201);
    }

    public function show(Employee $employee)
    {
        $employee = $this->employeeService->getEmployeeById($employee->id);
        return $this->sendSuccess($employee, 'Employee retrieved successfully');
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'department' => 'nullable|string',
            'position' => 'nullable|string',
            'salary' => 'nullable|numeric|min:0',
            'allowance' => 'nullable|numeric|min:0',
            'status' => 'in:active,inactive,on_leave,resigned',
            'hired_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $updated = $this->employeeService->updateEmployee($employee->id, $validated);
        if ($updated) {
            return $this->sendSuccess([], 'Employee updated successfully');
        }
        return $this->sendError('Failed to update employee', 400);
    }

    public function destroy(Employee $employee)
    {
        $deleted = $this->employeeService->deleteEmployee($employee->id);
        if ($deleted) {
            return $this->sendSuccess([], 'Employee deleted successfully');
        }
        return $this->sendError('Failed to delete employee', 400);
    }

    public function getByDepartment(string $department)
    {
        $employees = $this->employeeService->getByDepartment($department);
        return $this->sendSuccess($employees, 'Employees retrieved successfully');
    }

    public function getActiveEmployees()
    {
        $employees = $this->employeeService->getByStatus('active');
        return $this->sendSuccess([
            'count' => $employees->count(),
            'employees' => $employees,
        ], 'Active employees retrieved successfully');
    }

    public function getStatistics()
    {
        $total = Employee::count();
        $active = Employee::where('status', 'active')->count();
        $inactive = Employee::where('status', 'inactive')->count();
        $avgSalary = $this->employeeService->calculateAverageSalary();

        return $this->sendSuccess([
            'total_employees' => $total,
            'active_employees' => $active,
            'inactive_employees' => $inactive,
            'average_salary' => $avgSalary,
        ], 'Employee statistics retrieved successfully');
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');
        if (!$query) {
            return $this->sendError('Search query is required', 400);
        }

        $employees = $this->employeeService->searchEmployees($query);
        return $this->sendSuccess($employees, 'Search results retrieved successfully');
    }

    public function getAttendanceHistory(Employee $employee, Request $request)
    {
        $startDate = $request->get('start_date') ? Carbon::parse($request->get('start_date')) : null;
        $endDate = $request->get('end_date') ? Carbon::parse($request->get('end_date')) : null;

        $attendance = $this->employeeService->getAttendanceHistory($employee->id, $startDate, $endDate);
        return $this->sendSuccess($attendance, 'Attendance history retrieved successfully');
    }
}
