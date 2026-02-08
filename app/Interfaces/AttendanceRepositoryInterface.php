<?php

namespace App\Interfaces;

use App\Models\Attendance;
use Illuminate\Database\Eloquent\Collection;

interface AttendanceRepositoryInterface
{
    /**
     * Get all attendance records
     */
    public function getAll(): Collection;

    /**
     * Get attendance by ID
     */
    public function getById(int $id): ?Attendance;

    /**
     * Create new attendance record
     */
    public function create(array $data): Attendance;

    /**
     * Update attendance record
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete attendance record
     */
    public function delete(int $id): bool;

    /**
     * Get attendance by employee and date range
     */
    public function getByEmployeeAndDateRange(int $employeeId, $startDate, $endDate): Collection;

    /**
     * Get attendance statistics for employee
     */
    public function getStatistics(int $employeeId): array;
}
