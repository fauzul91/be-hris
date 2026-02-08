<?php

namespace App\Jobs;

use App\Models\Payroll;
use App\Services\PayrollService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessPayrollJob implements ShouldQueue
{
    use Queueable;

    protected $payrollId;
    protected $action; // 'calculate', 'approve', 'pay'

    public function __construct(int $payrollId, string $action = 'calculate')
    {
        $this->payrollId = $payrollId;
        $this->action = $action;
    }

    public function handle(PayrollService $payrollService): void
    {
        try {
            $payroll = Payroll::find($this->payrollId);

            if (!$payroll) {
                Log::error("Payroll not found for ID: {$this->payrollId}");
                return;
            }

            switch ($this->action) {
                case 'calculate':
                    $payrollService->calculatePayroll($this->payrollId);
                    Log::info("Payroll calculated successfully for ID: {$this->payrollId}");
                    break;

                case 'approve':
                    $payrollService->approvePayroll($this->payrollId);
                    Log::info("Payroll approved successfully for ID: {$this->payrollId}");
                    break;

                case 'pay':
                    $payrollService->processPay($this->payrollId);
                    Log::info("Payroll paid successfully for ID: {$this->payrollId}");
                    break;

                default:
                    Log::warning("Unknown payroll action: {$this->action}");
            }
        } catch (\Exception $e) {
            Log::error("Error processing payroll: " . $e->getMessage(), [
                'payroll_id' => $this->payrollId,
                'action' => $this->action,
            ]);
            throw $e;
        }
    }
}
