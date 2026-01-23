<?php

use App\Http\Api\Controllers\LeaveApplicationController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/cuti', [LeaveApplicationController::class, 'indexEmployee']);
    Route::post('/cuti', [LeaveApplicationController::class, 'store']);
    Route::prefix('admin')->group(function () {
        Route::get('/cuti', [LeaveApplicationController::class, 'indexAdmin']);
        Route::patch('/cuti/{id}/approve', [LeaveApplicationController::class, 'approve']);
        Route::patch('/cuti/{id}/reject', [LeaveApplicationController::class, 'reject']);
    });
});