<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\Paginator;

class EmployeeService
{
    /**
     * Get all employees with pagination
     */
    public function getAllEmployees(int $perPage = 15)
    {
        return Employee::with('user')
            ->paginate($perPage);
    }

    /**
     * Get employee by ID with relationships
     */
    public function getEmployeeById(int $id): ?Employee
    {
        return Employee::with(['user', 'payrolls', 'attendances', 'leaveApplications'])
            ->find($id);
    }

    /**
     * Create new employee
     */
    public function createEmployee(array $data): Employee
    {
        return Employee::create($data);
    }

    /**
     * Update employee
     */
    public function updateEmployee(int $id, array $data): bool
    {
        $employee = Employee::find($id);
        return $employee ? $employee->update($data) : false;
    }

    /**
     * Delete employee
     */
    public function deleteEmployee(int $id): bool
    {
        $employee = Employee::find($id);
        return $employee ? $employee->delete() : false;
    }

    /**
     * Get employees by department
     */
    public function getByDepartment(string $department): Collection
    {
        return Employee::where('department', $department)->get();
    }

    /**
     * Get active employees count
     */
    public function getActiveEmployeesCount(): int
    {
        return Employee::where('status', 'active')->count();
    }

    /**
     * Get employees by status
     */
    public function getByStatus(string $status): Collection
    {
        return Employee::where('status', $status)->get();
    }

    /**
     * Calculate average salary
     */
    public function calculateAverageSalary(): float
    {
        $total = Employee::where('status', 'active')->sum('salary');
        $count = Employee::where('status', 'active')->count();
        return $count > 0 ? $total / $count : 0;
    }

    /**
     * Get attendance record for employee
     */
    public function getAttendanceHistory(int $employeeId, ?\DateTime $startDate = null, ?\DateTime $endDate = null)
    {
        $query = Attendance::where('employee_id', $employeeId);

        if ($startDate) {
            $query->whereDate('attendance_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('attendance_date', '<=', $endDate);
        }

        return $query->orderBy('attendance_date', 'desc')->get();
    }

    /**
     * Search employees
     */
    public function searchEmployees(string $query): Collection
    {
        return Employee::where('employee_id', 'like', "%$query%")
            ->orWhere('position', 'like', "%$query%")
            ->orWhere('department', 'like', "%$query%")
            ->orWhereHas('user', function ($q) use ($query) {
                $q->where('name', 'like', "%$query%")
                    ->orWhere('email', 'like', "%$query%");
            })
            ->get();
    }
}
