<?php

use App\Http\Middleware\SetLocale;
use App\Models\CmsDocument;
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
