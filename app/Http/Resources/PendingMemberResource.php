<?php

namespace App\Http\Resources;

use App\Enums\VolunteerTeam;
use App\Models\User;
use App\Models\UserSkill;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A member waiting for verification, with their Join Us answers, for the
 * admin verification queue only (ADM-VER-01). Includes contact details:
 * organizers need the phone number to reach new members.
 *
 * @mixin User
 */
class PendingMemberResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $application = $this->volunteerApplication;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'firstName' => $this->first_name,
            'lastName' => $this->last_name,
            'email' => $this->email,
            'emailVerified' => $this->hasVerifiedEmail(),
            'phone' => $this->phone,
            'address' => $this->address,
            'registeredAt' => $this->created_at?->toIso8601String(),
            'skills' => $this->skills->map(fn (UserSkill $skill): string => $skill->skill->name?->in() ?? '')->values()->all(),
            'application' => $application === null ? null : [
                'availabilityHoursPerWeek' => $application->availability_hours_per_week,
                'commitmentDuration' => $application->commitment_duration?->value,
                'impactTeams' => $application->impact_teams?->map(fn (VolunteerTeam $team): string => $team->value)->values()->all() ?? [],
                'impactTeamOther' => $application->impact_team_other,
                'contributionIdea' => $application->contribution_idea,
                'commitsExtraTime' => $application->commits_extra_time,
                'attendsMeetups' => $application->attends_meetups,
                'preferredTimes' => $application->preferred_times,
                'educationBackground' => $application->education_background,
                'professionalExperience' => $application->professional_experience,
                'previousVolunteerExperience' => $application->previous_volunteer_experience,
                'missionInterest' => $application->mission_interest,
            ],
        ];
    }
}
