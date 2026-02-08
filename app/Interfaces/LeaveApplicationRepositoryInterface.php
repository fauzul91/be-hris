<?php

namespace App\Interfaces;

interface LeaveApplicationRepositoryInterface
{
    public function getLeaveApplication(int $showPerPage, array $status = [], string $userId = null);
    public function getTotalDaysUsed($userId, $year);
    public function create(array $data);
    public function findById(int $id);
    public function updateStatus(int $id, string $status);
    public function existOverlap($userId, $startDate, $endDate);
}