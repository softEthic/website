<?php

use App\Models\User;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Support\Facades\URL;
use Inertia\Testing\AssertableInertia as Assert;

function confirmLink(User $user, ?string $hash = null, int $days = 7): string
{
    return URL::temporarySignedRoute('email.confirm', now()->addDays($days), [
        'user' => $user->id,
        'hash' => $hash ?? sha1($user->email),
    ]);
}

it('confirms a pending member\'s email without signing in', function () {
    $user = User::factory()->pending()->unverified()->create();

    $this->get(confirmLink($user))
        ->assertRedirect('/account/pending')
        ->assertSessionHas('status', 'Your email address is confirmed. Thank you!');

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
    $this->assertGuest();

    $this->get('/account/pending')
        ->assertInertia(fn (Assert $page) => $page->where('status', 'Your email address is confirmed. Thank you!'));
});

it('sends active members to sign in after confirming', function () {
    $user = User::factory()->unverified()->create();

    $this->get(confirmLink($user))->assertRedirect('/login');

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});

it('links the verification email to this page for a week', function () {
    $this->freezeSecond();
    $user = User::factory()->pending()->unverified()->create();

    $link = (new VerifyEmailNotification)->toMail($user)->actionUrl;

    $this->travel(6)->days();
    $this->get($link)->assertRedirect('/account/pending');
    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});

it('refuses tampered, expired and wrong-email links', function (string $case) {
    $user = User::factory()->pending()->unverified()->create();

    $link = match ($case) {
        'unsigned' => "/email/confirm/{$user->id}/".sha1($user->email),
        'expired' => confirmLink($user, days: -1),
        default => confirmLink($user, sha1('someone@else.org')),
    };

    $this->get($link)->assertForbidden();

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
})->with(['unsigned', 'expired', 'hash of another email']);
