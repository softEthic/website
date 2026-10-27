<?php

use App\Models\User;
use App\Support\EmailPreviews;
use Database\Seeders\CmsSeeder;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(CmsSeeder::class);
    $this->admin = User::factory()->admin()->create();
});

it('forbids members from email previews', function () {
    $this->actingAs(User::factory()->create())->get('/admin/settings/emails/reset-password')->assertForbidden();
    $this->actingAs(User::factory()->create())->get('/admin/settings/emails/reset-password/render')->assertForbidden();
});

it('lists every email on the settings page', function () {
    $this->actingAs($this->admin)
        ->get('/admin/settings')
        ->assertInertia(fn (Assert $page) => $page
            ->where('emails', fn ($emails) => collect($emails)->pluck('key')->all() === EmailPreviews::EMAILS)
            ->where('emails.0.name', 'Password reset'));
});

it('opens a preview page in the chosen language', function () {
    $this->actingAs($this->admin)
        ->get('/admin/settings/emails/registration-received?locale=fr')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/emails/show')
            ->where('email.key', 'registration-received')
            ->where('previewLocale', 'fr')
            ->where('previewUrl', route('admin.emails.render', ['email' => 'registration-received', 'locale' => 'fr'])));
});

it('renders every email in English and French without sending anything', function (string $email, string $locale) {
    Notification::fake();
    $usersBefore = User::query()->count();

    $html = $this->actingAs($this->admin)
        ->get("/admin/settings/emails/{$email}/render?locale={$locale}")
        ->assertOk()
        ->getContent();

    expect($html)->toContain(asset('images/ctm-logo.png'))
        ->toContain("lang=\"{$locale}\"")
        ->toContain($locale === 'fr' ? 'Tous droits réservés.' : 'All rights reserved.');
    expect(User::query()->count())->toBe($usersBefore);
    Notification::assertNothingSent();
})->with(EmailPreviews::EMAILS)->with(['en', 'fr']);

it('returns 404 for an unknown email', function () {
    $this->actingAs($this->admin)->get('/admin/settings/emails/nope')->assertNotFound();
    $this->actingAs($this->admin)->get('/admin/settings/emails/nope/render')->assertNotFound();
});
