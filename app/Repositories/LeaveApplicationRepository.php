<?php

namespace App\Repositories;

use App\Interfaces\LeaveApplicationRepositoryInterface;
use App\Models\LeaveApplication;

class LeaveApplicationRepository implements LeaveApplicationRepositoryInterface
{
    public function getLeaveApplication(int $perPage = 10, array $status = [], string $userId = null)
    {
        $data = LeaveApplication::query()
            ->with('user:id,name')
            ->select('id', 'user_id', 'start_date', 'end_date', 'reason', 'attachment', 'status');

        if (!empty($status)) {
            $data->whereIn('status', $status);
        }

        if ($userId) {
            $data->where('user_id', $userId);
        }

        return $data->latest()->paginate($perPage);
    }
    public function create(array $data)
    {
        return LeaveApplication::create($data);
    }

    public function findById(int $id)
    {
        return LeaveApplication::findOrFail($id);
    }

    public function updateStatus(int $id, string $status)
    {
        return LeaveApplication::where('id', $id)->update(['status' => $status]);
    }
}