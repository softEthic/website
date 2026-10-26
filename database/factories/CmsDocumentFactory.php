<?php

namespace Database\Factories;

use App\Enums\CmsDocumentKind;
use App\Models\CmsDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CmsDocument>
 */
class CmsDocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(2),
            'kind' => CmsDocumentKind::Page,
            'draft' => [],
        ];
    }

    /**
     * A global shared by every page.
     */
    public function global(): static
    {
        return $this->state(fn (array $attributes) => [
            'kind' => CmsDocumentKind::Global,
        ]);
    }

    /**
     * A document whose draft is already visible to visitors.
     *
     * @param  array<string, mixed>  $content
     */
    public function published(array $content = []): static
    {
        return $this->state(fn (array $attributes) => [
            'draft' => $content,
            'published' => $content,
            'published_at' => now(),
        ]);
    }
}
