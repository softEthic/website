<?php

use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Inertia\Testing\AssertableInertia as Assert;

it('shows the login page to guests', function () {
    $this->get('/login')->assertOk()->assertInertia(fn (Assert $page) => $page->component('auth/login'));
});

it('validates fields live without signing in (Precognition)', function () {
    $user = User::factory()->create();

    $this->withPrecognition()
        ->postJson('/login', ['email' => '', 'password' => ''])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email', 'password']);

    $this->withPrecognition()
        ->postJson('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertSuccessfulPrecognition();

    $this->assertGuest();
});

it('returns to the page the member was trying to open', function () {
    $user = User::factory()->create();

    $this->get('/member/playbook')->assertRedirect('/login');

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect('/member/playbook');
});

it('signs active members in and sends them to the member portal', function () {
    $user = User::factory()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect('/member');

    $this->assertAuthenticatedAs($user);
});

it('remembers the member when asked', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', ['email' => $user->email, 'password' => 'password', 'remember' => 'on']);

    $response->assertCookie(Auth::guard('web')->getRecallerName());
    expect($user->fresh()->remember_token)->not->toBeNull();
});

it('refuses a wrong password with the normal message, whatever the account status', function (string $state) {
    $user = User::factory()->{$state}()->create();

    $this->from('/login')
        ->post('/login', ['email' => $user->email, 'password' => 'wrong-password'])
        ->assertRedirect('/login')
        ->assertSessionHasErrors(['email' => __('auth.failed')]);

    $this->assertGuest();
})->with(['active', 'pending', 'suspended', 'rejected']);

it('keeps accounts that are not active signed out', function (string $state, string $screen) {
    $user = User::factory()->{$state}()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password', 'remember' => 'on'])
        ->assertRedirect($screen)
        ->assertCookieMissing(Auth::guard('web')->getRecallerName());

    $this->assertGuest();
})->with([
    'pending verification' => ['pending', '/account/pending'],
    'suspended' => ['suspended', '/account/unavailable'],
    'rejected' => ['rejected', '/account/unavailable'],
]);

it('signs out members who are suspended while signed in', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->get('/member')->assertOk();

    $user->forceFill(['account_status' => 'suspended'])->save();

    $this->get('/member')->assertRedirect('/account/unavailable');
    $this->assertGuest();
});

it('does not count live field checks as sign-in attempts', function () {
    $user = User::factory()->create();

    foreach (range(1, 8) as $check) {
        $this->withPrecognition()
            ->withHeader('Precognition-Validate-Only', 'email')
            ->postJson('/login', ['email' => $user->email]);
    }

    $this->flushHeaders();
    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/member');
    RateLimiter::clear('live-check|127.0.0.1');
});

it('limits failed sign-in attempts to five a minute', function () {
    $user = User::factory()->create();

    foreach (range(1, 5) as $attempt) {
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong-password']);
    }

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertStatus(429);

    $this->assertGuest();
    RateLimiter::clear(strtolower($user->email).'|127.0.0.1');
});

it('signs members out', function () {
    $this->actingAs(User::factory()->create())
        ->post('/logout')
        ->assertRedirect('/');

    $this->assertGuest();
});

it('shows the account status screens to anyone', function (string $url, string $component) {
    $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page->component($component));
})->with([
    ['/account/pending', 'auth/pending'],
    ['/account/unavailable', 'auth/account-unavailable'],
]);
