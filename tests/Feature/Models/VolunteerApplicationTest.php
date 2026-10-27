<?php

use App\Enums\CommitmentDuration;
use App\Enums\VolunteerTeam;
use App\Models\User;
use App\Models\VolunteerApplication;
use Illuminate\Database\UniqueConstraintViolationException;

it('stores Join Us answers with their types', function () {
    $user = User::factory()->create();

    $user->volunteerApplication()->create([
        'commits_extra_time' => true,
        'attends_meetups' => false,
        'availability_hours_per_week' => 6,
        'commitment_duration' => CommitmentDuration::LongTerm,
        'impact_teams' => [VolunteerTeam::It, VolunteerTeam::Other],
        'impact_team_other' => 'Translation',
    ]);

    $application = $user->fresh()->volunteerApplication;

    expect($application->commits_extra_time)->toBeTrue()
        ->and($application->availability_hours_per_week)->toBe(6)
        ->and($application->commitment_duration)->toBe(CommitmentDuration::LongTerm)
        ->and($application->impact_teams->all())->toBe([VolunteerTeam::It, VolunteerTeam::Other])
        ->and($application->user->is($user))->toBeTrue();
});

it('allows one application per member', function () {
    $user = User::factory()->create();
    VolunteerApplication::factory()->for($user)->create();

    expect(fn () => VolunteerApplication::factory()->for($user)->create())
        ->toThrow(UniqueConstraintViolationException::class);
});
