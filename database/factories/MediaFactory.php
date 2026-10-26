<?php

namespace Database\Factories;

use App\Enums\MediaType;
use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Media>
 */
class MediaFactory extends Factory
{
    /**
     * Define the model's default state: an uploaded image.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => MediaType::Image,
            'name' => fake()->word().'.jpg',
            'disk' => 'public',
            'path' => 'media/'.fake()->unique()->uuid().'.jpg',
            'mime' => 'image/jpeg',
            'size' => fake()->numberBetween(10_000, 4_000_000),
            'width' => 1600,
            'height' => 900,
        ];
    }

    /**
     * An uploaded mp4 video.
     */
    public function video(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => MediaType::Video,
            'name' => fake()->word().'.mp4',
            'path' => 'media/'.fake()->unique()->uuid().'.mp4',
            'mime' => 'video/mp4',
            'width' => null,
            'height' => null,
        ]);
    }

    /**
     * A YouTube embed.
     */
    public function embed(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => MediaType::Embed,
            'name' => 'YouTube video',
            'disk' => null,
            'path' => null,
            'url' => 'https://www.youtube-nocookie.com/embed/'.fake()->unique()->bothify('???????????'),
            'mime' => null,
            'size' => null,
            'width' => null,
            'height' => null,
        ]);
    }
}
