<?php

use App\Models\Skill;
use App\Models\SkillCategory;
use Database\Seeders\SkillSeeder;

it('seeds the skill dictionary in English and French, safely twice', function () {
    $this->seed(SkillSeeder::class);
    $this->seed(SkillSeeder::class);

    $design = SkillCategory::query()->where('slug', 'design')->sole();

    expect(SkillCategory::query()->count())->toBe(3)
        ->and(Skill::query()->count())->toBe(9)
        ->and($design->skills->pluck('slug')->all())->toBe(['ui-ux-design', 'graphic-design'])
        ->and($design->skills->first()->name->in('fr'))->toBe('Design UI/UX')
        ->and($design->skills->first()->category->is($design))->toBeTrue();
});
