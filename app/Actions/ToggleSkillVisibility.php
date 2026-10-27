<?php

namespace App\Actions;

use App\Models\UserSkill;

/**
 * Shows or hides one of a member's skills on their public profile and in the
 * roster (DATA-SKILL-02). Hidden skills stay visible to the member and admins.
 */
class ToggleSkillVisibility
{
    public function handle(UserSkill $skill, bool $isPublic): UserSkill
    {
        $skill->update(['is_public' => $isPublic]);

        return $skill;
    }
}
