<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'name' => $this->name ?? 'N/A',
            'email' => $this->email,
            'roles' => $this->getRoleNames(),
            'login_method' => $this->provider_name ?? 'manual',
            'joined_at' => $this->created_at->format('d M Y') ?? '-',
        ];
    }
}
