<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HRAnalytics extends Model
{
    protected $table = 'hr_analytics';

    protected $fillable = [
        'report_date',
        'report_type',
        'total_employees',
        'active_employees',
        'inactive_employees',
        'total_payroll',
        'average_salary',
        'total_leaves',
        'present_days',
        'absent_days',
        'employee_satisfaction',
        'department_stats',
    ];

    protected $casts = [
        'report_date' => 'date',
        'total_payroll' => 'decimal:2',
        'average_salary' => 'decimal:2',
        'employee_satisfaction' => 'decimal:2',
        'department_stats' => 'array',
    ];

    /**
     * Get all analytics records for a period
     */
    public static function getByDateRange($startDate, $endDate, $type = 'monthly')
    {
        return self::whereBetween('report_date', [$startDate, $endDate])
            ->where('report_type', $type)
            ->get();
    }
}
