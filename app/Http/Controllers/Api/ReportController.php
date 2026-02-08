<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    use ApiResponse;

    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function employeeStats()
    {
        $report = $this->reportService->generateEmployeeStatsReport();
        return $this->sendSuccess($report, 'Employee statistics report retrieved successfully');
    }

    public function payrollReport(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);

        $report = $this->reportService->generatePayrollReport($startDate, $endDate);
        return $this->sendSuccess($report, 'Payroll report retrieved successfully');
    }

    public function attendanceReport(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);

        $report = $this->reportService->generateAttendanceReport($startDate, $endDate);
        return $this->sendSuccess($report, 'Attendance report retrieved successfully');
    }

    public function leaveAnalytics(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);

        $report = $this->reportService->generateLeaveAnalyticsReport($startDate, $endDate);
        return $this->sendSuccess($report, 'Leave analytics report retrieved successfully');
    }

    public function departmentAnalytics()
    {
        $report = $this->reportService->generateDepartmentAnalytics();
        return $this->sendSuccess($report, 'Department analytics retrieved successfully');
    }

    public function comprehensiveReport(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);

        $report = $this->reportService->generateComprehensiveReport($startDate, $endDate);
        return $this->sendSuccess($report, 'Comprehensive HR report retrieved successfully');
    }
}
