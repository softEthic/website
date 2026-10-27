<?php

namespace Database\Factories;

use App\Enums\AccountStatus;
use App\Enums\Role;
use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state: an active, verified member.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $firstName = fake()->firstName();
        $lastName = fake()->lastName();

        return [
            'name' => "{$firstName} {$lastName}",
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => Role::Member,
            'phone' => fake()->numerify('506-###-####'),
            'address' => fake()->streetAddress().', Moncton, NB',
            'account_status' => AccountStatus::Active,
            'verification_status' => VerificationStatus::VerifiedManual,
            'verified_at' => now(),
            'locale' => 'en',
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user is a CTM administrator.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => Role::Admin,
        ]);
    }

    /**
     * Just registered: waiting for in-person verification.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'account_status' => AccountStatus::Pending,
            'verification_status' => VerificationStatus::PendingVerification,
            'verified_at' => null,
            'verified_by' => null,
        ]);
    }

    /**
     * Verified and allowed in (the default).
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'account_status' => AccountStatus::Active,
            'verification_status' => VerificationStatus::VerifiedManual,
            'verified_at' => now(),
        ]);
    }

    /**
     * Blocked by an organizer after being verified.
     */
    public function suspended(): static
    {
        return $this->active()->state(fn (array $attributes) => [
            'account_status' => AccountStatus::Suspended,
        ]);
    }

    /**
     * Registration declined by an organizer.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'account_status' => AccountStatus::Pending,
            'verification_status' => VerificationStatus::Rejected,
            'verified_at' => null,
            'rejection_reason' => 'Could not confirm identity at the meetup.',
        ]);
    }
}
