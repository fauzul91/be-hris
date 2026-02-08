<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $employees = Employee::where('status', 'active')->get();
        $startDate = now()->subMonths(2)->startOfMonth();
        $endDate = now()->endOfMonth();

        foreach ($employees as $employee) {
            $currentDate = $startDate->copy();

            while ($currentDate <= $endDate) {
                if ($currentDate->isWeekend()) {
                    $currentDate->addDay();
                    continue;
                }

                $rand = rand(1, 100);
                if ($rand <= 80) {
                    $status = 'present';
                    $clockIn = $currentDate->copy()->setTime(rand(8, 9), rand(0, 59));
                    $clockOut = $clockIn->copy()->addHours(rand(8, 9))->addMinutes(rand(0, 59));
                } elseif ($rand <= 90) {
                    $status = 'absent';
                    $clockIn = null;
                    $clockOut = null;
                } elseif ($rand <= 95) {
                    $status = 'late';
                    $clockIn = $currentDate->copy()->setTime(9, rand(30, 59));
                    $clockOut = $clockIn->copy()->addHours(8);
                } elseif ($rand <= 98) {
                    $status = 'leave';
                    $clockIn = null;
                    $clockOut = null;
                } else {
                    $status = 'sick';
                    $clockIn = null;
                    $clockOut = null;
                }

                Attendance::create([
                    'employee_id' => $employee->id,
                    'attendance_date' => $currentDate,
                    'clock_in' => $clockIn,
                    'clock_out' => $clockOut,
                    'status' => $status,
                    'notes' => 'Auto-seeded attendance record',
                ]);

                $currentDate->addDay();
            }
        }
    }
}
