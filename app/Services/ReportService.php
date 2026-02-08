<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Attendance;
use App\Models\LeaveApplication;
use App\Models\HRAnalytics;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ReportService
{
    /**
     * Generate employee statistics report
     */
    public function generateEmployeeStatsReport(): array
    {
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'active')->count();
        $inactiveEmployees = Employee::where('status', 'inactive')->count();
        $onLeaveEmployees = Employee::where('status', 'on_leave')->count();

        $departmentStats = Employee::selectRaw('department, COUNT(*) as count')
            ->groupBy('department')
            ->get()
            ->toArray();

        $positionStats = Employee::selectRaw('position, COUNT(*) as count')
            ->groupBy('position')
            ->get()
            ->toArray();

        return [
            'total_employees' => $totalEmployees,
            'active_employees' => $activeEmployees,
            'inactive_employees' => $inactiveEmployees,
            'on_leave_employees' => $onLeaveEmployees,
            'department_breakdown' => $departmentStats,
            'position_breakdown' => $positionStats,
            'generated_at' => now(),
        ];
    }

    /**
     * Generate payroll report for period
     */
    public function generatePayrollReport(Carbon $startDate, Carbon $endDate): array
    {
        $payrolls = Payroll::whereBetween('period_start', [$startDate, $endDate])
            ->with(['employee.user'])
            ->get();

        $totalNetSalary = $payrolls->where('status', 'paid')->sum('net_salary');
        $totalGrossSalary = $payrolls->where('status', 'paid')->sum('gross_salary');
        $totalDeduction = $payrolls->where('status', 'paid')->sum('total_deduction');

        $statusBreakdown = $payrolls->groupBy('status')
            ->map(function ($items) {
                return $items->count();
            })
            ->toArray();

        return [
            'period' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d'),
            ],
            'total_employees_payroll' => $payrolls->count(),
            'total_gross_salary' => $totalGrossSalary,
            'total_deduction' => $totalDeduction,
            'total_net_salary' => $totalNetSalary,
            'average_net_salary' => $payrolls->count() > 0 ? $totalNetSalary / $payrolls->count() : 0,
            'status_breakdown' => $statusBreakdown,
            'payroll_details' => $payrolls->map(function ($payroll) {
                return [
                    'employee_name' => $payroll->employee->user->name,
                    'position' => $payroll->employee->position,
                    'department' => $payroll->employee->department,
                    'gross_salary' => $payroll->gross_salary,
                    'deduction' => $payroll->total_deduction,
                    'net_salary' => $payroll->net_salary,
                    'status' => $payroll->status,
                ];
            }),
            'generated_at' => now(),
        ];
    }

    /**
     * Generate attendance report
     */
    public function generateAttendanceReport(Carbon $startDate, Carbon $endDate): array
    {
        $attendances = Attendance::whereBetween('attendance_date', [$startDate, $endDate])
            ->with(['employee.user'])
            ->get();

        $statusBreakdown = $attendances->groupBy('status')
            ->map(function ($items) {
                return $items->count();
            })
            ->toArray();

        $employeeAttendance = $attendances->groupBy('employee_id')
            ->map(function ($records) {
                $total = $records->count();
                $present = $records->where('status', 'present')->count();
                $absent = $records->where('status', 'absent')->count();
                $late = $records->where('status', 'late')->count();

                return [
                    'total_days' => $total,
                    'present' => $present,
                    'absent' => $absent,
                    'late' => $late,
                    'percentage' => $total > 0 ? round(($present / $total) * 100, 2) : 0,
                ];
            });

        return [
            'period' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d'),
            ],
            'total_records' => $attendances->count(),
            'status_breakdown' => $statusBreakdown,
            'employee_attendance' => $employeeAttendance,
            'generated_at' => now(),
        ];
    }

    /**
     * Generate leave analytics report
     */
    public function generateLeaveAnalyticsReport(Carbon $startDate, Carbon $endDate): array
    {
        $leaveApplications = LeaveApplication::whereBetween('date_from', [$startDate, $endDate])
            ->with(['employee.user'])
            ->get();

        $statusBreakdown = $leaveApplications->groupBy('status')
            ->map(function ($items) {
                return $items->count();
            })
            ->toArray();

        $leaveTypeBreakdown = $leaveApplications->groupBy('leave_type')
            ->map(function ($items) {
                return [
                    'count' => $items->count(),
                    'total_days' => $items->sum('total_days'),
                ];
            })
            ->toArray();

        return [
            'period' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d'),
            ],
            'total_applications' => $leaveApplications->count(),
            'status_breakdown' => $statusBreakdown,
            'leave_type_breakdown' => $leaveTypeBreakdown,
            'total_leave_days' => $leaveApplications->sum('total_days'),
            'generated_at' => now(),
        ];
    }

    /**
     * Generate department analytics
     */
    public function generateDepartmentAnalytics(): array
    {
        $departments = Employee::where('status', 'active')
            ->selectRaw('department, COUNT(*) as employee_count')
            ->groupBy('department')
            ->get();

        $departmentData = $departments->map(function ($dept) {
            $employees = Employee::where('department', $dept->department)->get();
            return [
                'name' => $dept->department,
                'employee_count' => $dept->employee_count,
                'average_salary' => $employees->avg('salary'),
                'total_salary' => $employees->sum('salary'),
                'positions' => $employees->pluck('position')->unique()->toArray(),
            ];
        });

        return [
            'departments' => $departmentData,
            'total_departments' => $departments->count(),
            'generated_at' => now(),
        ];
    }

    /**
     * Save analytics to database
     */
    public function saveAnalytics(array $analyticsData): HRAnalytics
    {
        return HRAnalytics::create($analyticsData);
    }

    /**
     * Get analytics by date range
     */
    public function getAnalyticsByDateRange(Carbon $startDate, Carbon $endDate, string $type = 'monthly')
    {
        return HRAnalytics::whereBetween('report_date', [$startDate, $endDate])
            ->where('report_type', $type)
            ->orderBy('report_date', 'desc')
            ->get();
    }

    /**
     * Generate comprehensive HR report
     */
    public function generateComprehensiveReport(Carbon $startDate, Carbon $endDate): array
    {
        return [
            'employee_stats' => $this->generateEmployeeStatsReport(),
            'payroll_report' => $this->generatePayrollReport($startDate, $endDate),
            'attendance_report' => $this->generateAttendanceReport($startDate, $endDate),
            'leave_analytics' => $this->generateLeaveAnalyticsReport($startDate, $endDate),
            'department_analytics' => $this->generateDepartmentAnalytics(),
            'generated_at' => now(),
        ];
    }
}
