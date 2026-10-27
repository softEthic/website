<?php

namespace App\Models;

use App\Enums\CommitmentDuration;
use App\Enums\VolunteerTeam;
use Database\Factories\VolunteerApplicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * A member's answers to the Join Us form (DATA-USER-02), one per member.
 * Admin-only: never include it in roster, profile or public payloads.
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $contribution_idea
 * @property bool $commits_extra_time
 * @property bool $attends_meetups
 * @property string|null $preferred_times
 * @property int|null $availability_hours_per_week
 * @property CommitmentDuration|null $commitment_duration
 * @property string|null $education_background
 * @property string|null $professional_experience
 * @property string|null $previous_volunteer_experience
 * @property string|null $mission_interest
 * @property Collection<int, VolunteerTeam>|null $impact_teams
 * @property string|null $impact_team_other
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'contribution_idea', 'commits_extra_time', 'attends_meetups', 'preferred_times', 'availability_hours_per_week',
    'commitment_duration', 'education_background', 'professional_experience', 'previous_volunteer_experience',
    'mission_interest', 'impact_teams', 'impact_team_other',
])]
class VolunteerApplication extends Model
{
    /** @use HasFactory<VolunteerApplicationFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'commits_extra_time' => 'boolean',
            'attends_meetups' => 'boolean',
            'availability_hours_per_week' => 'integer',
            'commitment_duration' => CommitmentDuration::class,
            'impact_teams' => AsEnumCollection::of(VolunteerTeam::class),
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
