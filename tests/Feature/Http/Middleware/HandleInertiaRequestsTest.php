<?php

use App\Http\Middleware\SetLocale;
use App\Models\CmsDocument;
use App\Models\User;
use Database\Seeders\CmsSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(CmsSeeder::class);
});

it('shares the site and announcement globals with every page', function () {
    $this->withCookie(SetLocale::COOKIE, 'fr')
        ->get('/about')
        ->assertInertia(fn (Assert $page) => $page
            ->where('cms.site.meetup.day', 'tuesday')
            ->where('cms.site.meetup.location', 'Moncton (N.-B.)')
            ->where('cms.announcement.enabled', false));
});

it('shares the new values after a global is published', function () {
    $announcement = CmsDocument::query()->where('key', 'announcement')->sole();
    $announcement->update(['draft' => ['enabled' => true, 'text' => ['en' => 'Hackathon this Saturday']]]);
    $announcement->publish();

    $this->get('/')
        ->assertInertia(fn (Assert $page) => $page
            ->where('cms.announcement.enabled', true)
            ->where('cms.announcement.text', 'Hackathon this Saturday'));
});

it('shares only safe fields of the signed-in user', function () {
    $user = User::factory()->create(['phone' => '506-555-0100', 'address' => '1 Main St, Moncton']);

    $this->actingAs($user)
        ->get('/member/playbook')
        ->assertInertia(fn (Assert $page) => $page
            ->where('auth.user', fn ($shared) => array_keys(collect($shared)->all()) === ['id', 'name', 'email', 'role']));
});

it('shares pending work counts with admins only', function () {
    User::factory()->pending()->count(2)->create();
    User::factory()->rejected()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->get('/admin')
        ->assertInertia(fn (Assert $page) => $page->where('adminCounts', ['verifications' => 2]));

    $this->actingAs(User::factory()->create())
        ->get('/member/playbook')
        ->assertInertia(fn (Assert $page) => $page->where('adminCounts', null));
});
