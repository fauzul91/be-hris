<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'attendance_date',
        'clock_in',
        'clock_out',
        'status',
        'notes',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'clock_in' => 'string',
        'clock_out' => 'string',
    ];

    /**
     * Get the employee that owns this attendance.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Check if employee is late
     */
    public function isLate(): bool
    {
        if ($this->clock_in === null) {
            return false;
        }

        // Assuming work starts at 09:00
        return $this->clock_in->isAfter(\Carbon\Carbon::createFromTimeString('09:00:00'));
    }
}
