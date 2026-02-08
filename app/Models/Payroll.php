<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payroll extends Model
{
    protected $fillable = [
        'employee_id',
        'period_start',
        'period_end',
        'basic_salary',
        'gross_salary',
        'total_deduction',
        'net_salary',
        'status',
        'paid_date',
        'notes',
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'total_deduction' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'period_start' => 'date',
        'period_end' => 'date',
        'paid_date' => 'datetime',
    ];

    /**
     * Get the employee that owns the payroll.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get all payroll details.
     */
    public function details(): HasMany
    {
        return $this->hasMany(PayrollDetail::class);
    }

    /**
     * Calculate net salary from gross - deductions
     */
    public function calculateNetSalary(): void
    {
        $this->net_salary = $this->gross_salary - $this->total_deduction;
        $this->save();
    }

    /**
     * Mark payroll as paid
     */
    public function markAsPaid(): void
    {
        $this->status = 'paid';
        $this->paid_date = now();
        $this->save();
    }
}
