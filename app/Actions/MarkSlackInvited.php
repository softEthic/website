<?php

namespace App\Actions;

use App\Models\User;
use App\Support\Audit;

/**
 * Records that a member was invited to the CTM Slack (DATA-SLACK-01, D6:
 * manual in v1 but tracked). Used from the members page (ADM-MEM-03);
 * idempotent, keeps the first invitation date.
 */
class MarkSlackInvited
{
    /**
     * @return bool Whether the member was marked now (false if already invited).
     */
    public function handle(User $member): bool
    {
        if ($member->slack_invited_at !== null) {
            return false;
        }

        $member->forceFill(['slack_invited_at' => now()])->save();

        Audit::record('member.slack_invited', $member);

        return true;
    }
}
