<?php

namespace App\Actions;

use App\Enums\AccountStatus;
use App\Enums\VerificationStatus;
use App\Models\User;
use App\Notifications\MemberRejected;
use App\Support\Audit;
use Illuminate\Validation\ValidationException;

/**
 * An organizer declined a registration (ADM-VER-02). The account stays
 * inactive and keeps the reason; they're emailed the reason and who to contact. Verified members can't be
 * rejected; suspend them instead (ADM-MEM-03). Idempotent for members
 * already rejected.
 *
 * @throws ValidationException When the member is already verified.
 */
class RejectMember
{
    /**
     * @return bool Whether the member was rejected now (false if already rejected).
     */
    public function handle(User $member, User $organizer, string $reason): bool
    {
        if ($member->verification_status === VerificationStatus::Rejected) {
            return false;
        }

        if ($member->verification_status === VerificationStatus::VerifiedManual) {
            throw ValidationException::withMessages(['reason' => __('admin.verifications.errors.already_verified')]);
        }

        $member->forceFill([
            'verification_status' => VerificationStatus::Rejected,
            'account_status' => AccountStatus::Pending,
            'verified_at' => null,
            'verified_by' => $organizer->id,
            'rejection_reason' => $reason,
        ])->save();

        Audit::record('member.rejected', $member, ['reason' => $reason]);
        $member->notify(new MemberRejected($reason));

        return true;
    }
}
