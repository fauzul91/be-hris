<?php

namespace App\Http\Api\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeaveApplicationRequest;
use App\Services\LeaveApplicationService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class LeaveApplicationController extends Controller
{
    use ApiResponse;

    protected $leaveService;

    public function __construct(LeaveApplicationService $leaveService)
    {
        $this->leaveService = $leaveService;
    }

    public function indexEmployee(Request $request)
    {
        $data = $this->leaveService->getEmployeeHistory($request->per_page ?? 10);
        return $this->successResponse($data, 'Riwayat cuti berhasil diambil');
    }

    public function indexAdmin(Request $request)
    {
        $status = $request->status ? [$request->status] : [];
        $data = $this->leaveService->getAllApplications($request->per_page ?? 15, $status);
        return $this->successResponse($data, 'Daftar pengajuan cuti untuk admin');
    }

    public function store(StoreLeaveApplicationRequest $request)
    {
        try {
            $result = $this->leaveService->createLeaveApplication($request->validated());
            return $this->successResponse($result, 'Pengajuan cuti berhasil dibuat', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Gagal membuat pengajuan: ' . $e->getMessage(), 500);
        }
    }

    public function approve($id)
    {
        $this->leaveService->approve($id);
        return $this->successResponse(null, 'Pengajuan cuti disetujui');
    }

    public function reject($id)
    {
        $this->leaveService->reject($id);
        return $this->successResponse(null, 'Pengajuan cuti ditolak');
    }
}
