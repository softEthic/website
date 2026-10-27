<?php

use App\Models\CmsDocument;
use App\Models\User;
use Database\Seeders\CmsSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(fn () => $this->seed(CmsSeeder::class));

it('forbids members from settings', function () {
    $this->actingAs(User::factory()->create())->get('/admin/settings')->assertForbidden();
});

it('summarizes the published site settings and links to the editor', function () {
    $admin = User::factory()->admin()->create();
    $site = CmsDocument::query()->where('key', 'site')->sole();
    $site->update(['draft' => ['contactEmail' => 'draft@example.org'] + $site->draft]);

    $this->actingAs($admin)
        ->get('/admin/settings')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/settings')
            ->where('site.meetup.day', 'tuesday')
            ->where('site.meetup.startTime', '18:00')
            ->where('site.contactEmail', null)
            ->where('site.hasSlackInvite', false)
            ->where('site.socials', 2)
            ->where('site.hasDraftChanges', true)
            ->whereNot('site.publishedAt', null));
});
