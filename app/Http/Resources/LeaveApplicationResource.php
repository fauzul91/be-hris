<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeaveApplicationResource extends JsonResource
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
            'user' => $this->when($request->user()?->hasRole('admin'), [
                'id' => $this->user_id,
                'name' => $this->user->name ?? 'N/A',
            ]),
            'date' => [
                'start' => $this->start_date,
                'end' => $this->end_date,
                'formatted' => Carbon::parse($this->start_date)->format('d M Y') . ' - ' . Carbon::parse($this->end_date)->format('d M Y'),
            ],
            'duration' => $this->duration . ' Hari',
            'reason' => $this->reason,
            'attachment' => $this->attachment_file ? url('storage/' . $this->attachment_file) : null,
            'status' => $this->status,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}