<?php

use App\Enums\Agreement;
use App\Models\AgreementAcceptance;
use App\Models\User;
use Database\Seeders\CmsSeeder;
use Illuminate\Database\UniqueConstraintViolationException;

it('reads the version members accept from the published legal page', function (Agreement $agreement) {
    $this->seed(CmsSeeder::class);

    expect($agreement->currentVersion())->not->toBe('');
})->with(Agreement::cases());

it('keeps one acceptance per agreement version, so new versions add history', function () {
    $user = User::factory()->create();

    $user->agreementAcceptances()->create(['agreement' => Agreement::Nda, 'version' => '1.0', 'accepted_at' => now()]);
    $user->agreementAcceptances()->create(['agreement' => Agreement::Nda, 'version' => '1.1', 'accepted_at' => now()]);

    expect($user->agreementAcceptances()->pluck('version')->all())->toBe(['1.0', '1.1'])
        ->and(fn () => AgreementAcceptance::factory()->for($user)->create(['agreement' => Agreement::Nda, 'version' => '1.0']))
        ->toThrow(UniqueConstraintViolationException::class);
});
