<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PayrollResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employee_id' => $this->employee_id,
            'employee' => [
                'id' => $this->employee->id,
                'name' => $this->employee->user->name ?? null,
                'employee_id' => $this->employee->employee_id,
                'department' => $this->employee->department,
            ],
            'period' => [
                'start' => $this->period_start->format('Y-m-d'),
                'end' => $this->period_end->format('Y-m-d'),
            ],
            'basic_salary' => (float) $this->basic_salary,
            'gross_salary' => (float) $this->gross_salary,
            'total_deduction' => (float) $this->total_deduction,
            'net_salary' => (float) $this->net_salary,
            'status' => $this->status,
            'paid_date' => $this->paid_date?->format('Y-m-d H:i:s'),
            'notes' => $this->notes,
            'details' => PayrollDetailResource::collection($this->details),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
