<?php

namespace App\Actions;

use App\Enums\AccountStatus;
use App\Enums\VerificationStatus;
use App\Models\User;
use App\Notifications\MemberApproved;
use App\Support\Audit;

/**
 * An organizer verified a member in person (ADM-VER-02): the account becomes
 * active, the member can sign in and gets a welcome email. Idempotent: verifying twice changes
 * nothing, and it never reactivates a suspended member.
 */
class VerifyMember
{
    /**
     * @return bool Whether the member was verified now (false if already verified).
     */
    public function handle(User $member, User $organizer): bool
    {
        if ($member->verification_status === VerificationStatus::VerifiedManual) {
            return false;
        }

        $previous = $member->verification_status;

        $member->forceFill([
            'verification_status' => VerificationStatus::VerifiedManual,
            'account_status' => AccountStatus::Active,
            'verified_at' => now(),
            'verified_by' => $organizer->id,
            'rejection_reason' => null,
        ])->save();

        Audit::record('member.verified', $member, ['from' => $previous->value]);
        $member->notify(new MemberApproved);

        return true;
    }
}
