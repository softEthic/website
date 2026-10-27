<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A member row in admin tables. Contact details (phone, address) are left out
 * on purpose: only the member detail page shows them (ADM-MEM-02).
 *
 * @mixin User
 */
class MemberResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role->value,
            'accountStatus' => $this->account_status->value,
            'verificationStatus' => $this->verification_status->value,
            'joinedAt' => $this->created_at?->toIso8601String(),
            'lastActiveAt' => $this->last_active_at?->toIso8601String(),
        ];
    }
}
