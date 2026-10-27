<?php

namespace Database\Factories;

use App\Enums\SkillProficiency;
use App\Models\Skill;
use App\Models\User;
use App\Models\UserSkill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserSkill>
 */
class UserSkillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'skill_id' => Skill::factory(),
            'proficiency' => fake()->randomElement(SkillProficiency::cases()),
            'tools' => fake()->randomElements(['React', 'Laravel', 'Figma', 'Python', 'SQL', 'Notion'], 2),
            'is_public' => true,
        ];
    }

    /**
     * Hidden from the public profile and roster.
     */
    public function hidden(): static
    {
        return $this->state(fn (array $attributes) => ['is_public' => false]);
    }
}
