<?php

namespace App\Actions;

use App\Enums\AccountStatus;
use App\Enums\Agreement;
use App\Enums\Role;
use App\Enums\VerificationStatus;
use App\Models\User;
use App\Notifications\NewRegistration;
use App\Notifications\RegistrationReceived;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

/**
 * Creates a pending member from the Join Us form (AUTH-REG-06): the account,
 * the application answers, the 1–3 skills and the five agreement
 * acceptances, all or nothing. The member isn't signed in; an organizer
 * verifies them in person first. Emails go out once everything is saved.
 */
class RegisterMember
{
    /**
     * @param  array<string, mixed>  $input  Validated by RegisterRequest.
     */
    public function handle(array $input): User
    {
        $user = DB::transaction(function () use ($input): User {
            $user = new User([
                'first_name' => $input['first_name'],
                'last_name' => $input['last_name'],
                'email' => $input['email'],
                'phone' => $input['phone'],
                'address' => $input['address'],
                'password' => $input['password'],
                'locale' => App::currentLocale(),
            ]);
            $user->forceFill([
                'role' => Role::Member,
                'account_status' => AccountStatus::Pending,
                'verification_status' => VerificationStatus::PendingVerification,
            ])->save();

            $user->volunteerApplication()->create([
                'contribution_idea' => $input['contribution_idea'] ?? null,
                'commits_extra_time' => (bool) ($input['commits_extra_time'] ?? false),
                'attends_meetups' => (bool) ($input['attends_meetups'] ?? false),
                'preferred_times' => $input['preferred_times'] ?? null,
                'availability_hours_per_week' => $input['availability_hours_per_week'],
                'commitment_duration' => $input['commitment_duration'] ?? null,
                'education_background' => $input['education_background'],
                'professional_experience' => $input['professional_experience'],
                'previous_volunteer_experience' => $input['previous_volunteer_experience'] ?? null,
                'mission_interest' => $input['mission_interest'],
                'impact_teams' => $input['impact_teams'],
                'impact_team_other' => $input['impact_team_other'] ?? null,
            ]);

            /** @var list<int> $skills */
            $skills = $input['skills'];

            foreach ($skills as $skillId) {
                $user->skills()->create(['skill_id' => $skillId, 'is_public' => true]);
            }

            foreach (Agreement::cases() as $agreement) {
                $user->agreementAcceptances()->create([
                    'agreement' => $agreement,
                    'version' => $agreement->currentVersion(),
                    'accepted_at' => now(),
                ]);
            }

            return $user;
        });

        // Laravel's Registered listener sends the email verification link.
        event(new Registered($user));
        $user->notify(new RegistrationReceived);
        Notification::send(
            User::query()->where('role', Role::Admin)->active()->get(),
            new NewRegistration($user),
        );

        return $user;
    }
}
