<?php

namespace App\Repositories;

use App\Enums\LeaveRequestStatus;
use App\Interfaces\LeaveApplicationRepositoryInterface;
use App\Models\LeaveApplication;

class LeaveApplicationRepository implements LeaveApplicationRepositoryInterface
{
    public function getLeaveApplication(int $perPage = 10, array $status = [], string $userId = null)
    {
        $data = LeaveApplication::query()
            ->with('user:id,name')
            ->select('id', 'user_id', 'start_date', 'end_date', 'duration', 'reason', 'attachment_file', 'status', 'created_at');

        if (!empty($status)) {
            $data->whereIn('status', $status);
        }

        if ($userId) {
            $data->where('user_id', $userId);
        }

        return $data->latest()->paginate($perPage);
    }
    public function getTotalDaysUsed($userId, $year)
    {
        return (int) LeaveApplication::query()
            ->where('user_id', $userId)
            ->whereIn('status', [
                LeaveRequestStatus::APPROVED->value,
                LeaveRequestStatus::PENDING->value
            ])
            ->where(function ($query) use ($year) {
                $query->whereYear('start_date', $year)
                    ->orWhereYear('end_date', $year);
            })
            ->sum('duration');
    }
    public function create(array $data)
    {
        return LeaveApplication::create($data);
    }

    public function findById(int $id)
    {
        return LeaveApplication::findOrFail($id);
    }

    public function updateStatus(int $id, string $status): LeaveApplication
    {
        $leave = LeaveApplication::findOrFail($id);
        $leave->update([
            'status' => $status,
        ]);
        return $leave;
    }

    public function existOverlap($userId, $startDate, $endDate)
    {
        return LeaveApplication::where('user_id', $userId)
            ->where('status', '!=', 'rejected')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('start_date', '<=', $endDate)
                    ->where('end_date', '>=', $startDate);
            })->exists();
    }
}