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

it('never overwrites skills admins already edited', function () {
    $this->seed(SkillSeeder::class);

    $skill = Skill::query()->where('slug', 'copywriting')->sole();
    $skill->update(['name' => ['en' => 'Writing', 'fr' => 'Écriture'], 'sort_order' => 9]);
    SkillCategory::query()->where('slug', 'design')->sole()->update(['name' => ['en' => 'UX', 'fr' => 'UX']]);

    $this->seed(SkillSeeder::class);

    expect($skill->fresh()->name->in('en'))->toBe('Writing')
        ->and($skill->fresh()->sort_order)->toBe(9)
        ->and(SkillCategory::query()->where('slug', 'design')->sole()->name->in('fr'))->toBe('UX');
});

it('adds skills that are new in the dictionary', function () {
    $this->seed(SkillSeeder::class);
    Skill::query()->where('slug', 'copywriting')->delete();

    $this->seed(SkillSeeder::class);

    expect(Skill::query()->where('slug', 'copywriting')->exists())->toBeTrue()
        ->and(Skill::query()->count())->toBe(9);
});
