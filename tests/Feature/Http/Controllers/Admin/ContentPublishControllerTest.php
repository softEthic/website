<?php

use App\Models\AuditLog;
use App\Models\CmsDocument;
use App\Models\User;
use Database\Seeders\CmsSeeder;
use Illuminate\Support\Facades\URL;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(CmsSeeder::class);
    $this->admin = User::factory()->admin()->create();
});

function editHomeHero(string $title): CmsDocument
{
    $document = CmsDocument::query()->where('key', 'home')->firstOrFail();
    $draft = $document->draft;
    $draft['hero']['title'] = ['en' => $title];
    $document->update(['draft' => $draft]);

    return $document;
}

it('forbids members from publishing', function () {
    editHomeHero('Draft title');

    $this->actingAs(User::factory()->create())
        ->post('/admin/content/home/_publish')
        ->assertForbidden();

    $this->get('/')->assertInertia(fn (Assert $page) => $page->where('content.hero.title', 'Empowering Moncton through volunteering'));
});

describe('publish', function () {
    it('shows the draft to visitors and records who published it', function () {
        editHomeHero('Published title');

        $this->get('/')->assertInertia(fn (Assert $page) => $page->where('content.hero.title', 'Empowering Moncton through volunteering'));

        $this->actingAs($this->admin)
            ->post('/admin/content/home/_publish')
            ->assertRedirect()
            ->assertInertiaFlash('status', 'Published. Visitors now see these changes.');

        $this->get('/')->assertInertia(fn (Assert $page) => $page->where('content.hero.title', 'Published title'));

        $audit = AuditLog::query()->sole();

        expect($audit->action)->toBe('cms.published')
            ->and($audit->user_id)->toBe($this->admin->id)
            ->and($audit->subject->is(CmsDocument::query()->where('key', 'home')->first()))->toBeTrue()
            ->and($audit->changes['before']['hero']['title']['en'])->toBe('Empowering Moncton through volunteering')
            ->and($audit->changes['after']['hero']['title']['en'])->toBe('Published title');
    });

    it('rejects a draft with problems and links to them in the editor', function () {
        editHomeHero('');

        $this->actingAs($this->admin)
            ->get('/admin/content/home')
            ->assertInertia(fn (Assert $page) => $page->where('problems', [[
                'path' => 'hero/title',
                'label' => 'Hero › Title',
                'message' => 'The Title field needs an English version.',
            ]]));

        $this->actingAs($this->admin)
            ->post('/admin/content/home/_publish')
            ->assertSessionHasErrors(['publish' => 'Some fields need fixing before this page can be published.']);

        expect(AuditLog::query()->count())->toBe(0)
            ->and(CmsDocument::query()->where('key', 'home')->first()->published['hero']['title']['en'])
            ->toBe('Empowering Moncton through volunteering');
    });

    it('points problems inside list items to the item by its key', function () {
        $document = CmsDocument::query()->where('key', 'home')->firstOrFail();
        $draft = $document->draft;
        $draft['howWeOperate']['blocks'][1]['title'] = null;
        $document->update(['draft' => $draft]);

        $this->actingAs($this->admin)
            ->get('/admin/content/home')
            ->assertInertia(fn (Assert $page) => $page
                ->where('problems.0.path', 'howWeOperate/blocks/infrastructure/title')
                ->where('problems.0.label', 'How we operate › Blocks › Our infrastructure › Title'));
    });
});

describe('discard', function () {
    it('restores the published content and records it', function () {
        editHomeHero('Unwanted title');

        $this->actingAs($this->admin)
            ->post('/admin/content/home/_discard')
            ->assertRedirect('/admin/content/home');

        $document = CmsDocument::query()->where('key', 'home')->firstOrFail();

        expect($document->draft)->toBe($document->published)
            ->and(AuditLog::query()->sole()->action)->toBe('cms.discarded')
            ->and(AuditLog::query()->sole()->changes['discarded']['hero']['title'])->toBe(['en' => 'Unwanted title']);
    });

    it('does nothing when there are no unpublished changes', function () {
        $this->actingAs($this->admin)->post('/admin/content/home/_discard');

        expect(AuditLog::query()->count())->toBe(0);
    });
});

describe('preview', function () {
    it('opens the public page with the draft through a signed link', function () {
        editHomeHero('Preview title');

        $response = $this->actingAs($this->admin)->get('/admin/content/home/_preview');
        $link = $response->headers->get('Location');

        expect($link)->toStartWith(url('/').'?cms_preview=home')->toContain('signature=');

        $this->get($link)->assertInertia(fn (Assert $page) => $page
            ->where('content.hero.title', 'Preview title')
            ->where('cmsPreview', true));

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->where('content.hero.title', 'Empowering Moncton through volunteering')
            ->where('cmsPreview', false));
    });

    it('previews globals on the home page', function () {
        $site = CmsDocument::query()->where('key', 'site')->firstOrFail();
        $site->update(['draft' => ['meetup' => ['day' => 'friday']] + $site->draft]);

        $link = $this->actingAs($this->admin)->get('/admin/content/site/_preview')->headers->get('Location');

        $this->get($link)->assertInertia(fn (Assert $page) => $page->where('cms.site.meetup.day', 'friday'));
    });

    it('rejects tampered and expired preview links', function () {
        $this->get('/?cms_preview=home&signature=forged')->assertForbidden();

        $expired = URL::temporarySignedRoute('home', now()->subMinute(), ['cms_preview' => 'home']);

        $this->get($expired)->assertForbidden();
    });
});
