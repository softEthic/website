<?php

use App\Models\User;
use App\Notifications\ResetPasswordNotification as ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(fn () => Notification::fake());

it('emails a reset link and shares the confirmation with the page', function () {
    $user = User::factory()->create();

    $this->from('/forgot-password')
        ->post('/forgot-password', ['email' => $user->email])
        ->assertRedirect('/forgot-password')
        ->assertSessionHas('status', __('passwords.sent'));

    Notification::assertSentTo($user, ResetPassword::class);

    $this->get('/forgot-password')
        ->assertInertia(fn (Assert $page) => $page->component('auth/forgot-password')->where('status', __('passwords.sent')));
});

it('allows one reset link per minute for the same email', function () {
    $user = User::factory()->create();

    $this->post('/forgot-password', ['email' => $user->email]);

    $this->from('/forgot-password')
        ->post('/forgot-password', ['email' => $user->email])
        ->assertSessionHasErrors(['email' => __('passwords.throttled')]);

    Notification::assertSentToTimes($user, ResetPassword::class, 1);
});

it('opens the reset page with the token and email', function () {
    $this->get('/reset-password/a-token?email=member%40example.org')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/reset-password')
            ->where('token', 'a-token')
            ->where('email', 'member@example.org')
            ->where('passwordRules', 'minlength: 8; required: lower; required: upper; required: digit;'));
});

it('resets the password with a valid token', function () {
    $user = User::factory()->create();
    $this->post('/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
        $this->post('/reset-password', [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'New-password-2026',
            'password_confirmation' => 'New-password-2026',
        ])->assertRedirect('/login')->assertSessionHasNoErrors();

        return true;
    });

    expect(Hash::check('New-password-2026', $user->fresh()->password))->toBeTrue();
});

it('refuses a new password that breaks the rules', function () {
    $user = User::factory()->create();

    $this->post('/reset-password', [
        'token' => Password::broker()->createToken($user),
        'email' => $user->email,
        'password' => 'weakpass',
        'password_confirmation' => 'weakpass',
    ])->assertSessionHasErrors('password');
});

it('refuses an invalid token', function () {
    $user = User::factory()->create();

    $this->post('/reset-password', [
        'token' => 'not-a-real-token',
        'email' => $user->email,
        'password' => 'New-password-2026',
        'password_confirmation' => 'New-password-2026',
    ])->assertSessionHasErrors(['email' => __('passwords.token')]);
});
