<?php

namespace App\Console\Commands;

use App\Services\PayrollService;
use App\Models\Employee;
use Illuminate\Console\Command;
use Carbon\Carbon;

class GenerateMonthlyPayroll extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payroll:generate-monthly {--month= : Month (1-12)} {--year= : Year (YYYY)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate monthly payroll for all active employees';

    /**
     * Execute the console command.
     */
    public function handle(PayrollService $payrollService)
    {
        $month = $this->option('month') ?? now()->month;
        $year = $this->option('year') ?? now()->year;

        $this->info("Starting monthly payroll generation for {$month}/{$year}...");

        try {
            $this->info("Creating payrolls for active employees...");
            $payrolls = $payrollService->createMonthlyPayrollForAllEmployees($month, $year);

            $this->info("Created {$payrolls->count()} payroll(s)");

            // Calculate all payrolls
            $this->info("Calculating payrolls...");
            foreach ($payrolls as $payroll) {
                $payrollService->calculatePayroll($payroll->id);
            }
            $this->info("All payrolls calculated successfully!");

            $this->info("Monthly payroll generation completed successfully!");
            $this->info("Total employees processed: {$payrolls->count()}");

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
