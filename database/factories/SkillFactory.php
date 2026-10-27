<?php

namespace Database\Factories;

use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Skill>
 */
class SkillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = ucfirst(fake()->unique()->word()).' '.fake()->word();

        return [
            'skill_category_id' => SkillCategory::factory(),
            'slug' => str($name)->slug()->toString(),
            'name' => ['en' => $name, 'fr' => $name],
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    /**
     * Retired from the dictionary: existing profiles keep it, nobody can add it.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['is_active' => false]);
    }
}
