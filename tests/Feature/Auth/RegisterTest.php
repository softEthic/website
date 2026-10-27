<?php

use App\Enums\AccountStatus;
use App\Enums\Agreement;
use App\Enums\VerificationStatus;
use App\Enums\VolunteerTeam;
use App\Models\Skill;
use App\Models\User;
use App\Models\VolunteerApplication;
use App\Notifications\NewRegistration;
use App\Notifications\RegistrationReceived;
use App\Notifications\VerifyEmailNotification;
use Database\Seeders\CmsSeeder;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(CmsSeeder::class);
    Notification::fake();
    $this->skills = Skill::factory()->count(3)->create();
});

function joinUsForm(array $overrides = []): array
{
    return array_replace([
        'first_name' => 'Amélie',
        'last_name' => 'Cormier',
        'email' => 'Amelie@Example.org',
        'phone' => '+1 (506) 555-0100',
        'address' => '1 Main St, Moncton, NB',
        'password' => 'Moncton2026',
        'password_confirmation' => 'Moncton2026',
        'contribution_idea' => 'Help with a transit app.',
        'commits_extra_time' => true,
        'attends_meetups' => true,
        'preferred_times' => 'Tuesday evenings',
        'availability_hours_per_week' => 5,
        'commitment_duration' => 'long_term',
        'education_background' => 'BSc, Université de Moncton',
        'professional_experience' => 'Junior developer',
        'skills' => Skill::query()->orderBy('id')->limit(2)->pluck('id')->all(),
        'previous_volunteer_experience' => null,
        'mission_interest' => 'Open data for the city.',
        'impact_teams' => ['it', 'other'],
        'impact_team_other' => 'Translation',
        'agreements' => collect(Agreement::cases())->mapWithKeys(fn (Agreement $agreement) => [$agreement->value => true])->all(),
    ], $overrides);
}

it('shows the wizard with each step\'s fields and the skill dictionary', function () {
    Skill::factory()->inactive()->create();

    $this->get('/register')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/register')
            ->where('steps.1', ['first_name', 'last_name', 'email', 'phone', 'address', 'password', 'password_confirmation'])
            ->where('maxSkills', 3)
            ->where('skillCategories', fn ($categories) => collect($categories)->flatMap(fn ($category) => $category['skills'])->count() === 3)
            ->where('agreements.0', ['key' => 'intellectual_property', 'url' => route('legal.intellectual-property')]));
});

it('creates a pending member with answers, skills and agreements, without signing in', function () {
    $this->withCookie('locale', 'fr')
        ->post('/register', joinUsForm())
        ->assertRedirect('/register/complete');

    $this->assertGuest();
    $user = User::query()->where('email', 'amelie@example.org')->sole();

    expect($user->name)->toBe('Amélie Cormier')
        ->and($user->account_status)->toBe(AccountStatus::Pending)
        ->and($user->verification_status)->toBe(VerificationStatus::PendingVerification)
        ->and($user->locale)->toBe('fr')
        ->and($user->volunteerApplication->availability_hours_per_week)->toBe(5)
        ->and($user->volunteerApplication->impact_teams->all())->toBe([VolunteerTeam::It, VolunteerTeam::Other])
        ->and($user->skills()->orderBy('skill_id')->pluck('skill_id')->all())->toBe(joinUsForm()['skills'])
        ->and($user->skills()->first()->proficiency)->toBeNull()
        ->and($user->agreementAcceptances()->count())->toBe(5)
        ->and($user->agreementAcceptances()->where('agreement', Agreement::Privacy)->value('version'))->toBe(Agreement::Privacy->currentVersion());
});

it('emails the new member (request received and confirm your email) and the organizers', function () {
    $admin = User::factory()->admin()->create();
    User::factory()->admin()->suspended()->create();

    $this->post('/register', joinUsForm());

    $user = User::query()->where('email', 'amelie@example.org')->sole();
    Notification::assertSentTo($user, RegistrationReceived::class);
    Notification::assertSentTo($user, VerifyEmailNotification::class);
    Notification::assertSentTo($admin, NewRegistration::class, fn (NewRegistration $notification) => $notification->member->is($user));
    Notification::assertCount(3);
});

it('rejects invalid answers with clear messages', function (array $overrides, string $field, string $message) {
    User::factory()->create(['email' => 'taken@example.org']);

    $this->post('/register', joinUsForm($overrides))->assertSessionHasErrors([$field => $message]);

    expect(User::query()->where('email', 'amelie@example.org')->exists())->toBeFalse();
})->with([
    'email already registered' => [['email' => 'taken@example.org'], 'email', 'This email is already registered. Sign in instead?'],
    'phone with letters' => [['phone' => '506-CALL-NOW'], 'phone', 'Use digits, spaces and + ( ) - . only.'],
    'no skills' => [['skills' => []], 'skills', 'The skills field is required.'],
    'four skills' => [['skills' => [1, 2, 3, 4]], 'skills', 'The skills field must not have more than 3 items.'],
    'availability over 40' => [['availability_hours_per_week' => 41], 'availability_hours_per_week', 'The availability per week field must be between 1 and 40.'],
    'other team without details' => [['impact_team_other' => ''], 'impact_team_other', 'The other team field is required.'],
    'missing an agreement' => [['agreements' => ['privacy' => true]], 'agreements.nda', 'Please read and accept this document.'],
]);

it('validates one step live without creating anything', function () {
    $this->withPrecognition()
        ->withHeader('Precognition-Validate-Only', 'first_name,email')
        ->postJson('/register', ['first_name' => '', 'email' => 'not-an-email'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['first_name', 'email'])
        ->assertJsonMissingValidationErrors(['phone', 'skills']);

    expect(User::query()->count())->toBe(0);
});

it('accepts the password live once the confirmation matches', function () {
    $this->withPrecognition()
        ->withHeader('Precognition-Validate-Only', 'password')
        ->postJson('/register', ['password' => 'Moncton2026', 'password_confirmation' => ''])
        ->assertJsonValidationErrors(['password']);

    $this->withPrecognition()
        ->withHeader('Precognition-Validate-Only', 'password,password_confirmation')
        ->postJson('/register', ['password' => 'Moncton2026', 'password_confirmation' => 'Moncton2026'])
        ->assertSuccessfulPrecognition();
});

it('saves nothing when any part fails', function () {
    VolunteerApplication::creating(fn () => throw new RuntimeException('Database went away'));

    expect(fn () => $this->withoutExceptionHandling()->post('/register', joinUsForm()))->toThrow(RuntimeException::class);

    expect(User::query()->count())->toBe(0);
    Notification::assertNothingSent();
});

it('does not count live field checks against the submission limit', function () {
    foreach (range(1, 20) as $check) {
        $this->withPrecognition()
            ->withHeader('Precognition-Validate-Only', 'first_name')
            ->postJson('/register', ['first_name' => 'Amélie'])
            ->assertSuccessfulPrecognition();
    }

    $this->flushHeaders();
    $this->post('/register', joinUsForm())->assertRedirect('/register/complete');
    RateLimiter::clear('live-check|127.0.0.1');
});

it('still limits live field checks to 60 a minute per IP', function () {
    foreach (range(1, 60) as $check) {
        $this->withPrecognition()->withHeader('Precognition-Validate-Only', 'first_name')->postJson('/register', ['first_name' => 'A']);
    }

    $this->withPrecognition()
        ->withHeader('Precognition-Validate-Only', 'first_name')
        ->postJson('/register', ['first_name' => 'A'])
        ->assertStatus(429);
    RateLimiter::clear('live-check|127.0.0.1');
});

it('limits Join Us submissions to 10 a minute per IP', function () {
    foreach (range(1, 10) as $attempt) {
        $this->post('/register', ['first_name' => '']);
    }

    $this->post('/register', joinUsForm())->assertStatus(429);
    RateLimiter::clear('127.0.0.1');
});
