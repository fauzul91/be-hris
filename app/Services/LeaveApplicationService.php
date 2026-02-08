<?php

namespace App\Services;

use App\Enums\LeaveRequestStatus;
use App\Exceptions\LeaveQuotaException;
use App\Interfaces\LeaveApplicationRepositoryInterface;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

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
        return DB::transaction(function () use ($data) {
            $userId = auth()->id();
            $start = Carbon::parse($data['start_date']);
            $end = Carbon::parse($data['end_date']);

            $this->validatePolicy($userId, $start, $end);
            $duration = $start->diffInWeekdays($end) + 1;
            $this->checkQuota($userId, $start->year, $duration);

            $payload = array_merge($data, [
                'user_id' => $userId,
                'duration' => $duration,
                'status' => LeaveRequestStatus::PENDING->value,
                'attachment_file' => $this->handleUpload($data['attachment_file'] ?? null),
            ]);

            return $this->leaveApplicationRepository->create($payload);
        });
    }
    private function validatePolicy($userId, $start, $end)
    {
        if ($end->lt($start)) {
            throw new LeaveQuotaException("Tanggal akhir tidak boleh mendahului tanggal mulai.", "INVALID_DATE_RANGE");
        }

        if ($start->year > (now()->year + 1)) {
            throw new LeaveQuotaException("Belum bisa mengajukan cuti untuk tahun " . $start->year, "YEAR_OUT_OF_RANGE");
        }

        $overlap = $this->leaveApplicationRepository->existOverlap($userId, $start, $end);
        if ($overlap) {
            throw new LeaveQuotaException("Anda sudah memiliki pengajuan cuti yang bentrok di tanggal tersebut.", "DATE_OVERLAP");
        }
    }
    private function checkQuota($userId, $year, $duration)
    {
        if ($duration > 12) {
            throw new LeaveQuotaException("Satu pengajuan cuti tidak boleh melebihi 12 hari.", "EXCEEDS_SINGLE_LIMIT");
        }

        $usedDays = $this->leaveApplicationRepository->getTotalDaysUsed($userId, $year);
        $remaining = 12 - $usedDays;

        if ($duration > $remaining) {
            throw new LeaveQuotaException(
                "Jatah cuti tahun $year tidak mencukupi. Sisa: $remaining hari, diajukan: $duration hari.",
                "INSUFFICIENT_QUOTA"
            );
        }
    }
    private function handleUpload($file)
    {
        if ($file instanceof UploadedFile) {
            return $file->store('attachments/leaves', 'public');
        }
        return null;
    }
    public function approve($id)
    {
        $leave = $this->leaveApplicationRepository->findById($id);
        if ($leave->status !== LeaveRequestStatus::PENDING->value) {
            throw new DomainException('Hanya pengajuan cuti dengan status menunggu persetujuan yang dapat disetujui.');
        }
        return $this->leaveApplicationRepository->updateStatus($id, LeaveRequestStatus::APPROVED->value);
    }
    public function reject($id)
    {
        $leave = $this->leaveApplicationRepository->findById($id);
        if ($leave->status !== LeaveRequestStatus::PENDING->value) {
            throw new DomainException('Hanya pengajuan cuti dengan status menunggu persetujuan yang dapat ditolak.');
        }
        return $this->leaveApplicationRepository->updateStatus($id, LeaveRequestStatus::REJECTED->value);
    }
}