<?php

use App\Actions\AddUserSkill;
use App\Enums\SkillProficiency;
use App\Models\Skill;
use App\Models\User;
use App\Models\UserSkill;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->add = fn (array $input) => app(AddUserSkill::class)->handle($this->user, $input);
});

function skillErrors(Closure $add, array $input): array
{
    try {
        $add($input);
    } catch (ValidationException $exception) {
        return $exception->errors();
    }

    return [];
}

it('adds a dictionary skill to the member, public by default', function () {
    $skill = Skill::factory()->create();

    $userSkill = ($this->add)(['skill_id' => $skill->id, 'proficiency' => 'advanced', 'tools' => ['Figma']]);

    expect($userSkill->proficiency)->toBe(SkillProficiency::Advanced)
        ->and($userSkill->tools)->toBe(['Figma'])
        ->and($userSkill->is_public)->toBeTrue()
        ->and($this->user->skills()->count())->toBe(1);
});

it('refuses a 13th skill', function () {
    UserSkill::factory()->count(12)->for($this->user)->create();

    expect(skillErrors($this->add, ['skill_id' => Skill::factory()->create()->id, 'proficiency' => 'basic']))
        ->toBe(['skill_id' => ['You can list up to 12 skills. Remove one to add another.']]);
    expect($this->user->skills()->count())->toBe(12);
});

it('refuses skills that are not active in the dictionary', function (string $case) {
    $skillId = $case === 'inactive' ? Skill::factory()->inactive()->create()->id : 999_999;

    expect(skillErrors($this->add, ['skill_id' => $skillId, 'proficiency' => 'basic']))
        ->toBe(['skill_id' => ['Pick a skill from the list.']]);
})->with(['inactive', 'unknown']);

it('refuses the same skill twice', function () {
    $skill = Skill::factory()->create();
    ($this->add)(['skill_id' => $skill->id, 'proficiency' => 'basic']);

    expect(skillErrors($this->add, ['skill_id' => $skill->id, 'proficiency' => 'expert']))
        ->toBe(['skill_id' => ['This skill is already on your profile.']]);
});

it('refuses an unknown proficiency', function () {
    expect(skillErrors($this->add, ['skill_id' => Skill::factory()->create()->id, 'proficiency' => 'guru']))
        ->toHaveKey('proficiency');
});
