<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LeaveApplicationController;
use App\Http\Controllers\Api\OAuthController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\PayrollController;
use App\Http\Controllers\Api\ReportController;

Route::get('/auth/{provider}/redirect', [OAuthController::class, 'redirectToProvider']);
Route::get('/auth/{provider}/callback', [OAuthController::class, 'callback']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Employee Routes (Accessible to all authenticated users)
    Route::get('/employees/search', [EmployeeController::class, 'search']);
    Route::get('/employees/stats', [EmployeeController::class, 'getStatistics']);
    Route::get('/employees/{employee}/attendance', [EmployeeController::class, 'getAttendanceHistory']);

    // Leave Application Routes
    Route::middleware('role:employee')->group(function () {
        Route::get('/cuti', [LeaveApplicationController::class, 'indexEmployee']);
        Route::post('/cuti', [LeaveApplicationController::class, 'store']);
    });

    Route::prefix('admin')->middleware('role:admin')->group(function () {
        // Leave Management
        Route::get('/cuti', [LeaveApplicationController::class, 'indexAdmin']);
        Route::patch('/cuti/{id}/approve', [LeaveApplicationController::class, 'approve']);
        Route::patch('/cuti/{id}/reject', [LeaveApplicationController::class, 'reject']);

        // Employee Management
        Route::apiResource('employees', EmployeeController::class);
        Route::get('employees/department/{department}', [EmployeeController::class, 'getByDepartment']);
        Route::get('employees/status/active', [EmployeeController::class, 'getActiveEmployees']);

        // Payroll Management
        Route::apiResource('payrolls', PayrollController::class);
        Route::post('payrolls/{payroll}/add-component', [PayrollController::class, 'addComponent']);
        Route::post('payrolls/{payroll}/calculate', [PayrollController::class, 'calculate']);
        Route::post('payrolls/{payroll}/approve', [PayrollController::class, 'approve']);
        Route::post('payrolls/{payroll}/pay', [PayrollController::class, 'processPay']);
        Route::get('payrolls/{payroll}/slip', [PayrollController::class, 'generateSlip']);
        Route::post('payrolls/monthly/create', [PayrollController::class, 'createMonthly']);

        // Reports & Analytics
        Route::get('reports/employee-stats', [ReportController::class, 'employeeStats']);
        Route::get('reports/payroll', [ReportController::class, 'payrollReport']);
        Route::get('reports/attendance', [ReportController::class, 'attendanceReport']);
        Route::get('reports/leave-analytics', [ReportController::class, 'leaveAnalytics']);
        Route::get('reports/department-analytics', [ReportController::class, 'departmentAnalytics']);
        Route::get('reports/comprehensive', [ReportController::class, 'comprehensiveReport']);
    });
});