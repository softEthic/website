<?php

namespace Database\Factories;

use App\Enums\CommitmentDuration;
use App\Enums\VolunteerTeam;
use App\Models\User;
use App\Models\VolunteerApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VolunteerApplication>
 */
class VolunteerApplicationFactory extends Factory
{
    /**
     * Define the model's default state: realistic Join Us answers.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'contribution_idea' => fake()->randomElement([
                'Help build a bus schedule app for Codiac Transpo riders.',
                'Design accessible forms for local non-profits.',
                'Map community gardens and food banks in Greater Moncton.',
            ]),
            'commits_extra_time' => fake()->boolean(70),
            'attends_meetups' => fake()->boolean(80),
            'preferred_times' => fake()->randomElement(['Tuesday evenings', 'Weekends', 'Weekday evenings']),
            'availability_hours_per_week' => fake()->numberBetween(1, 10),
            'commitment_duration' => fake()->randomElement(CommitmentDuration::cases()),
            'education_background' => fake()->randomElement(['BSc Computer Science, Université de Moncton', 'Diploma in Graphic Design, NBCC', 'Self-taught']),
            'professional_experience' => fake()->randomElement(['Junior developer', 'UX designer', 'Project coordinator', 'Student']),
            'previous_volunteer_experience' => fake()->optional()->sentence(),
            'mission_interest' => 'I want to use my skills to help my community.',
            'impact_teams' => fake()->randomElements([VolunteerTeam::It, VolunteerTeam::Marketing, VolunteerTeam::Governance, VolunteerTeam::Pmo], 2),
            'impact_team_other' => null,
        ];
    }
}
