<?php

use App\Actions\ToggleSkillVisibility;
use App\Models\User;
use App\Models\UserSkill;

it('hides a skill from public payloads but keeps it for the member', function () {
    $user = User::factory()->create();
    $shown = UserSkill::factory()->for($user)->create();
    $hidden = UserSkill::factory()->for($user)->create();

    app(ToggleSkillVisibility::class)->handle($hidden, false);

    expect($user->publicSkills()->pluck('id')->all())->toBe([$shown->id])
        ->and($user->skills()->count())->toBe(2);

    app(ToggleSkillVisibility::class)->handle($hidden, true);

    expect($user->publicSkills()->count())->toBe(2);
});
