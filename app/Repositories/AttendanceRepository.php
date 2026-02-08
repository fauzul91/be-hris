<?php

namespace App\Repositories;

use App\Models\Attendance;
use App\Interfaces\AttendanceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class AttendanceRepository implements AttendanceRepositoryInterface
{
    /**
     * Get all attendance records
     */
    public function getAll(): Collection
    {
        return Attendance::all();
    }

    /**
     * Get attendance by ID
     */
    public function getById(int $id): ?Attendance
    {
        return Attendance::find($id);
    }

    /**
     * Create new attendance record
     */
    public function create(array $data): Attendance
    {
        return Attendance::create($data);
    }

    /**
     * Update attendance record
     */
    public function update(int $id, array $data): bool
    {
        $attendance = Attendance::find($id);
        return $attendance ? $attendance->update($data) : false;
    }

    /**
     * Delete attendance record
     */
    public function delete(int $id): bool
    {
        $attendance = Attendance::find($id);
        return $attendance ? $attendance->delete() : false;
    }

    /**
     * Get attendance by employee and date range
     */
    public function getByEmployeeAndDateRange(int $employeeId, $startDate, $endDate): Collection
    {
        return Attendance::where('employee_id', $employeeId)
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->orderBy('attendance_date', 'desc')
            ->get();
    }

    /**
     * Get attendance statistics for employee
     */
    public function getStatistics(int $employeeId): array
    {
        $records = Attendance::where('employee_id', $employeeId)->get();

        return [
            'total_days' => $records->count(),
            'present' => $records->where('status', 'present')->count(),
            'absent' => $records->where('status', 'absent')->count(),
            'late' => $records->where('status', 'late')->count(),
            'leave' => $records->where('status', 'leave')->count(),
            'sick' => $records->where('status', 'sick')->count(),
            'attendance_percentage' => $records->count() > 0
                ? round(($records->where('status', 'present')->count() / $records->count()) * 100, 2)
                : 0,
        ];
    }
}
