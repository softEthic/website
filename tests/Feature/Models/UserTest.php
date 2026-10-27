<?php

use App\Enums\AccountStatus;
use App\Enums\VerificationStatus;
use App\Models\User;

it('keeps the name in sync with the first and last name', function () {
    $user = User::factory()->create(['first_name' => 'Amélie', 'last_name' => 'Cormier']);

    expect($user->name)->toBe('Amélie Cormier');

    $user->update(['last_name' => 'LeBlanc']);

    expect($user->fresh()->name)->toBe('Amélie LeBlanc');
});

test('factory states describe where a member is in verification', function (string $state, AccountStatus $account, VerificationStatus $verification, bool $isActive) {
    $user = User::factory()->{$state}()->create();

    expect($user->account_status)->toBe($account)
        ->and($user->verification_status)->toBe($verification)
        ->and($user->isActive())->toBe($isActive);
})->with([
    'pending' => ['pending', AccountStatus::Pending, VerificationStatus::PendingVerification, false],
    'active' => ['active', AccountStatus::Active, VerificationStatus::VerifiedManual, true],
    'suspended' => ['suspended', AccountStatus::Suspended, VerificationStatus::VerifiedManual, false],
    'rejected' => ['rejected', AccountStatus::Pending, VerificationStatus::Rejected, false],
]);

it('starts new accounts pending verification and listed in the roster', function () {
    $user = User::query()->create([
        'first_name' => 'Noah',
        'last_name' => 'Gallant',
        'email' => 'noah@example.org',
        'password' => 'secret-password',
    ])->fresh();

    expect($user->account_status)->toBe(AccountStatus::Pending)
        ->and($user->verification_status)->toBe(VerificationStatus::PendingVerification)
        ->and($user->is_listed_in_roster)->toBeTrue();
});

it('does not let statuses, role or verification be mass assigned', function () {
    $user = User::factory()->pending()->create();

    $user->update([
        'role' => 'admin',
        'account_status' => 'active',
        'verification_status' => 'verified_manual',
        'verified_by' => $user->id,
        'last_active_at' => now(),
    ]);

    $user->refresh();

    expect($user->isAdmin())->toBeFalse()
        ->and($user->account_status)->toBe(AccountStatus::Pending)
        ->and($user->verification_status)->toBe(VerificationStatus::PendingVerification)
        ->and($user->verified_by)->toBeNull()
        ->and($user->last_active_at)->toBeNull();
});

it('keeps phone, address and rejection reason out of arrays and JSON', function () {
    $user = User::factory()->rejected()->create(['phone' => '506-555-0100', 'address' => '1 Main St']);

    expect($user->toArray())->not->toHaveKeys(['phone', 'address', 'rejection_reason', 'password'])
        ->and($user->makeVisible(['phone', 'address'])->toArray())->toHaveKeys(['phone', 'address']);
});

it('lists only active members in the active scope', function () {
    $active = User::factory()->create();
    User::factory()->pending()->create();
    User::factory()->suspended()->create();

    expect(User::query()->active()->pluck('id')->all())->toBe([$active->id]);
});

it('sends emails in the member\'s language, or English when unsupported or unset', function (?string $locale, string $expected) {
    expect(User::factory()->make(['locale' => $locale])->preferredLocale())->toBe($expected);
})->with([
    'french' => ['fr', 'fr'],
    'unsupported' => ['es', 'en'],
    'unset' => [null, 'en'],
]);
