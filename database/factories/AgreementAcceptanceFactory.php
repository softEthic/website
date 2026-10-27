<?php

namespace Database\Factories;

use App\Enums\Agreement;
use App\Models\AgreementAcceptance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AgreementAcceptance>
 */
class AgreementAcceptanceFactory extends Factory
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
            'agreement' => fake()->randomElement(Agreement::cases()),
            'version' => '1.0',
            'accepted_at' => now(),
        ];
    }
}
