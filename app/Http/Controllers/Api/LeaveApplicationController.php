<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeaveApplicationRequest;
use App\Http\Resources\LeaveApplicationResource;
use App\Http\Resources\PaginateResource;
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
        return $this->successResponse(new PaginateResource($data, LeaveApplicationResource::class), 'Riwayat cuti berhasil diambil');
    }

    public function indexAdmin(Request $request)
    {
        $status = $request->status ? [$request->status] : [];
        $data = $this->leaveService->getAllApplications($request->per_page ?? 10, $status);
        return $this->successResponse(new PaginateResource($data, LeaveApplicationResource::class), 'Daftar pengajuan cuti untuk admin');
    }

    public function store(StoreLeaveApplicationRequest $request)
    {
        $data = $this->leaveService->createLeaveApplication($request->validated());
        return $this->successResponse(new LeaveApplicationResource($data), 'Pengajuan cuti berhasil dibuat', 201);
    }

    public function approve($id)
    {
        $data = $this->leaveService->approve($id);
        return $this->successResponse(new LeaveApplicationResource($data), 'Pengajuan cuti disetujui');
    }

    public function reject($id)
    {
        $data = $this->leaveService->reject($id);
        return $this->successResponse(new LeaveApplicationResource($data), 'Pengajuan cuti ditolak');
    }
}