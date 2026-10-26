<?php

use App\Http\Middleware\SetLocale;
use App\Models\CmsDocument;
use Database\Seeders\CmsSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(CmsSeeder::class);
});

it('passes each landing page its CMS content', function (string $uri, string $component, string $field, string $expected) {
    $this->get($uri)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component($component)
            ->where("content.{$field}", $expected));
})->with([
    'home' => ['/', 'landing/home', 'hero.title', 'Empowering Moncton through volunteering'],
    'about' => ['/about', 'landing/about', 'mission.title', 'Who we are'],
    'volunteer' => ['/volunteer', 'landing/volunteer', 'howToJoin.heading', 'How joining works'],
    'contact' => ['/contact', 'landing/contact', 'intro.heading', 'Contact us'],
    'code of conduct' => ['/code-of-conduct', 'landing/legal', 'title', 'Code of Conduct'],
    'membership terms' => ['/membership-terms', 'landing/legal', 'title', 'Membership Terms'],
]);

it('serves the content in the visitor\'s language', function () {
    $this->withCookie(SetLocale::COOKIE, 'fr')
        ->get('/')
        ->assertInertia(fn (Assert $page) => $page
            ->where('content.hero.title', 'Faire avancer Moncton grâce au bénévolat'));
});

it('leaves out sections that editors hid', function () {
    $home = CmsDocument::query()->where('key', 'home')->sole();
    $draft = $home->draft;
    $draft['_sections'] = array_map(
        fn (array $section): array => $section['key'] === 'impact' ? ['key' => 'impact', 'hidden' => true] : $section,
        $draft['_sections'],
    );
    $home->update(['draft' => $draft]);
    $home->publish();

    $this->get('/')
        ->assertInertia(fn (Assert $page) => $page
            ->where('content.sections', ['hero', 'volunteerCta', 'howWeOperate', 'whatDrivesUs', 'featuredProjects', 'upcomingEvents', 'finalCta'])
            ->missing('content.impact'));
});
