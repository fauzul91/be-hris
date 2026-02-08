<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PayrollDetailResource extends JsonResource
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
            'payroll_id' => $this->payroll_id,
            'component_name' => $this->component_name,
            'component_type' => $this->component_type,
            'amount' => (float) $this->amount,
            'description' => $this->description,
            'created_at' => $this->created_at,
        ];
    }
}
