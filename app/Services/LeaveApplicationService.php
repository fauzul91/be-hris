<?php

namespace App\Services;

use App\Enums\LeaveRequestStatus;
use App\Interfaces\LeaveApplicationRepositoryInterface;

class LeaveApplicationService
{
    protected $leaveApplicationRepository;
    public function __construct(LeaveApplicationRepositoryInterface $leaveApplicationRepository)
    {
        $this->leaveApplicationRepository = $leaveApplicationRepository;
    }
    public function getEmployeeHistory($perPage)
    {
        return $this->leaveApplicationRepository->getLeaveApplication($perPage, [], auth()->id());
    }

    public function getAllApplications($perPage, array $status = [])
    {
        return $this->leaveApplicationRepository->getLeaveApplication($perPage, $status);
    }
    public function createLeaveApplication(array $data)
    {
        $data['user_id'] = auth()->id();
        $data['status'] = LeaveRequestStatus::PENDING->value;

        if (isset($data['attachment_file'])) {
            $data['attachment_file'] = $data['attachment_file']->store('attachments/leaves', 'public');
        }

        return $this->leaveApplicationRepository->create($data);
    }
    public function approve($id)
    {
        return $this->leaveApplicationRepository->updateStatus($id, LeaveRequestStatus::APPROVED->value);
    }
    public function reject($id)
    {
        return $this->leaveApplicationRepository->updateStatus($id, LeaveRequestStatus::REJECTED->value);
    }
}