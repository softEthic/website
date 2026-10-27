<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

function passwordPasses(string $password): bool
{
    return Validator::make(['password' => $password], ['password' => Password::defaults()])->passes();
}

it('requires 8 characters with upper and lower case letters and a number', function (string $password, bool $passes) {
    expect(passwordPasses($password))->toBe($passes);
})->with([
    'meets every rule' => ['Moncton2026', true],
    'too short' => ['Mo2026a', false],
    'no uppercase' => ['moncton2026', false],
    'no lowercase' => ['MONCTON2026', false],
    'no number' => ['MonctonNB', false],
]);

it('rejects passwords found in known breaches in production', function () {
    app()->detectEnvironment(fn () => 'production');
    $suffix = strtoupper(substr(sha1('Password123'), 5));
    Http::fake(['api.pwnedpasswords.com/*' => Http::response("{$suffix}:4242\r\n")]);

    expect(passwordPasses('Password123'))->toBeFalse()
        ->and(passwordPasses('Moncton-Volunteer-2026'))->toBeTrue();
});

it('skips the breach check during live validation', function () {
    app()->detectEnvironment(fn () => 'production');
    Http::fake();
    request()->attributes->set('precognitive', true);

    expect(passwordPasses('Password123'))->toBeTrue();
    Http::assertNothingSent();
});

it('gives password managers the same rules', function () {
    expect(Password::defaults()->toPasswordRulesString())->toBe('minlength: 8; required: lower; required: upper; required: digit;');
});
