<?php

namespace App\Modules\Authentication\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'preferred_language' => $this->preferred_language,
            'verification_status' => $this->verification_status,
            'mfa_enabled' => $this->mfa_enabled,
            'email_verified_at' => $this->email_verified_at?->toIso8601String(),
            'roles' => $this->whenLoaded('roles', fn () => $this->roles->pluck('name')),
            'tenant' => $this->whenLoaded('tenant', fn () => [
                'id' => $this->tenant->id,
                'name' => $this->tenant->name,
                'slug' => $this->tenant->slug,
                'default_language' => $this->tenant->default_language,
                'default_currency' => $this->tenant->default_currency,
            ]),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
