<?php

use App\Cms\Schema\DefinesDocument;
use App\Cms\Schema\Document;
use App\Cms\Schema\Field;
use App\Models\CmsDocument;
use App\Models\Media;
use App\Models\User;
use Database\Seeders\CmsSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(CmsSeeder::class);
    $this->admin = User::factory()->admin()->create();
});

function homeDraft(): array
{
    return CmsDocument::query()->where('key', 'home')->firstOrFail()->draft;
}

it('forbids members from the content editor', function () {
    $this->actingAs(User::factory()->create())
        ->get('/admin/content/home')
        ->assertForbidden();
});

describe('index', function () {
    it('lists every page and global with its publish status', function () {
        CmsDocument::query()->where('key', 'about')->update(['draft' => ['mission' => []]]);

        $this->actingAs($this->admin)
            ->get('/admin/content')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/content/index')
                ->has('documents', 12)
                ->where('documents.0.key', 'home')
                ->where('documents.0.label', 'Home')
                ->where('documents.0.hasDraftChanges', false)
                ->where('documents.1.key', 'about')
                ->where('documents.1.hasDraftChanges', true)
                ->where('documents.10.kind', 'global')
                ->where('documents.10.key', 'site'));
    });

    it('shows the media library with where each item is used', function () {
        $used = Media::factory()->create();
        $video = Media::factory()->video()->create();
        $draft = homeDraft();
        $draft['volunteerCta']['image'] = ['src' => $used->url(), 'alt' => null];
        CmsDocument::query()->where('key', 'home')->update(['draft' => $draft]);

        $this->actingAs($this->admin)
            ->get('/admin/content?section=media')
            ->assertInertia(fn (Assert $page) => $page
                ->where('section', 'media')
                ->where('media.data.0.id', $video->id)
                ->where('media.data.0.usages', [])
                ->where('media.data.1.usages.0.label', 'Home › Volunteer call to action › Image')
                ->where('media.data.1.usages.0.path', 'volunteerCta/image'));

        $this->actingAs($this->admin)
            ->get('/admin/content?section=media&type=video')
            ->assertInertia(fn (Assert $page) => $page
                ->where('mediaType', 'video')
                ->has('media.data', 1));
    });

    it('does not load media on the pages tab', function () {
        Media::factory()->create();

        $this->actingAs($this->admin)
            ->get('/admin/content')
            ->assertInertia(fn (Assert $page) => $page->where('section', 'pages')->where('media', null));
    });
});

describe('show', function () {
    it('opens the document with its sections and inline fieldsets', function () {
        $this->actingAs($this->admin)
            ->get('/admin/content/home')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/content/edit')
                ->where('document.label', 'Home')
                ->where('screen.kind', 'form')
                ->where('screen.sections.0.key', 'hero')
                ->where('screen.fields.0.kind', 'fieldset')
                ->where('screen.fields.0.name', 'seo')
                ->where('screen.values.seo.title.en', 'Civic Tech Moncton')
                ->where('tree.0.path', 'hero')
                ->where('layout', 'tree'));
    });

    it('opens a section with its fields and a link to its list', function () {
        $this->actingAs($this->admin)
            ->get('/admin/content/home/howWeOperate')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('breadcrumbs.1', ['label' => 'How we operate', 'path' => 'howWeOperate'])
                ->where('screen.fields.0.kind', 'input')
                ->where('screen.fields.0.type', 'translated_text')
                ->where('screen.fields.1.kind', 'link')
                ->where('screen.fields.1.path', 'howWeOperate/blocks')
                ->where('screen.fields.1.count', 2));
    });

    it('opens a list with its items', function () {
        $this->actingAs($this->admin)
            ->get('/admin/content/home/howWeOperate/blocks')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('screen.kind', 'list')
                ->where('screen.max', 4)
                ->where('screen.items.0.key', 'chapter')
                ->where('screen.items.0.path', 'howWeOperate/blocks/chapter'));
    });

    it('opens a list item and a single field', function (string $path, array $labels, array $fields) {
        $this->actingAs($this->admin)
            ->get("/admin/content/home/{$path}")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('screen.kind', 'form')
                ->where('breadcrumbs', fn ($breadcrumbs) => collect($breadcrumbs)->pluck('label')->all() === $labels)
                ->where('screen.fields', fn ($screenFields) => collect($screenFields)->pluck('name')->all() === $fields));
    })->with([
        'list item' => [
            'howWeOperate/blocks/chapter',
            ['Home', 'How we operate', 'Blocks', 'How we operate in Moncton'],
            ['eyebrow', 'title', 'body', 'image', 'video'],
        ],
        'single field' => [
            'howWeOperate/blocks/chapter/title',
            ['Home', 'How we operate', 'Blocks', 'How we operate in Moncton', 'Title'],
            ['title'],
        ],
    ]);

    it('explains where each site setting appears', function () {
        $this->actingAs($this->admin)
            ->get('/admin/content/site')
            ->assertInertia(fn (Assert $page) => $page
                ->where('screen.fields.0.name', 'meetup')
                ->where('screen.fields.0.fields.1.help', '24-hour time, e.g. 18:00. Shown with the day wherever the meetup appears.')
                ->where('screen.fields.1.name', 'contactEmail')
                ->where('screen.fields.1.help', 'Where "Contact an organizer" links go, also shown in email footers.'));

        $this->actingAs($this->admin)
            ->get('/admin/content/home/hero')
            ->assertInertia(fn (Assert $page) => $page->where('screen.fields.0.help', null));
    });

    it('remembers the focused layout', function () {
        $this->actingAs($this->admin)
            ->withUnencryptedCookie('cms_editor_layout', 'focused')
            ->get('/admin/content/home')
            ->assertInertia(fn (Assert $page) => $page->where('layout', 'focused'));
    });

    it('returns 404 for paths that are not in the schema or the content', function (string $url) {
        $this->actingAs($this->admin)->get($url)->assertNotFound();
    })->with([
        'unknown document' => ['/admin/content/nope'],
        'unknown field' => ['/admin/content/home/nope'],
        'unknown item' => ['/admin/content/home/howWeOperate/blocks/nope'],
        'below a simple field' => ['/admin/content/home/hero/title/en'],
    ]);
});

describe('update', function () {
    it('saves a form into the draft without publishing it', function () {
        $this->actingAs($this->admin)
            ->put('/admin/content/home/hero', [
                'title' => ['en' => 'New title', 'fr' => ''],
                'quote' => ['en' => '', 'fr' => ''],
                'video' => ['src' => 'https://www.youtube.com/embed/abc', 'poster' => ''],
                'videoCaption' => ['en' => 'Caption'],
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors()
            ->assertInertiaFlash('status', "Draft saved. Publish when you're ready for visitors to see it.");

        $document = CmsDocument::query()->where('key', 'home')->firstOrFail();

        expect($document->draft['hero'])->toBe([
            'title' => ['en' => 'New title'],
            'quote' => null,
            'video' => ['src' => 'https://www.youtube.com/embed/abc', 'poster' => null],
            'videoCaption' => ['en' => 'Caption'],
        ])
            ->and($document->published['hero']['title']['en'])->toBe('Empowering Moncton through volunteering')
            ->and($document->updated_by)->toBe($this->admin->id);
    });

    it('saves inline groups and converts input types', function () {
        $this->actingAs($this->admin)
            ->put('/admin/content/announcement', [
                'enabled' => '1',
                'text' => ['en' => 'Hackathon on Saturday'],
                'linkLabel' => ['en' => ''],
                'linkUrl' => '',
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($this->admin)
            ->put('/admin/content/site/meetup', [
                'day' => 'wednesday',
                'startTime' => '18:30',
                'endTime' => '',
                'location' => ['en' => 'Moncton'],
                'address' => '',
                'mapUrl' => '',
            ])
            ->assertSessionHasNoErrors();

        $announcement = CmsDocument::query()->where('key', 'announcement')->firstOrFail()->draft;
        $site = CmsDocument::query()->where('key', 'site')->firstOrFail()->draft;

        expect($announcement['enabled'])->toBeTrue()
            ->and($announcement['linkUrl'])->toBeNull()
            ->and($site['meetup']['day'])->toBe('wednesday')
            ->and($site['socials'])->toHaveCount(2);
    });

    it('saves a list item at its place in the list', function () {
        $this->actingAs($this->admin)
            ->put('/admin/content/home/howWeOperate/blocks/infrastructure/title', [
                'title' => ['en' => 'Updated block'],
            ])
            ->assertSessionHasNoErrors();

        expect(homeDraft()['howWeOperate']['blocks'][1]['title'])->toBe(['en' => 'Updated block'])
            ->and(homeDraft()['howWeOperate']['blocks'][1]['body'])->not->toBeNull();
    });

    it('rejects invalid values with the field label in the message', function () {
        $this->actingAs($this->admin)
            ->put('/admin/content/home/howWeOperate/blocks/chapter', [
                'title' => ['en' => ''],
                'image' => ['src' => str_repeat('a', 2049)],
            ])
            ->assertSessionHasErrors([
                'title' => 'The Title field needs an English version.',
                'image.src' => 'The Image field must not be greater than 2048 characters.',
            ]);
    });

    it('reorders and hides list items', function () {
        $this->actingAs($this->admin)
            ->put('/admin/content/home/howWeOperate/blocks', [
                'items' => [
                    ['key' => 'infrastructure', 'hidden' => false],
                    ['key' => 'chapter', 'hidden' => true],
                ],
            ])
            ->assertSessionHasNoErrors();

        $blocks = homeDraft()['howWeOperate']['blocks'];

        expect(array_column($blocks, '_key'))->toBe(['infrastructure', 'chapter'])
            ->and($blocks[1]['_hidden'])->toBeTrue()
            ->and($blocks[1]['title']['en'])->toBe('How we operate in Moncton');
    });

    it('only accepts http and https media sources', function () {
        $this->actingAs($this->admin)
            ->put('/admin/content/home/hero/video', ['video' => ['src' => 'javascript:alert(1)']])
            ->assertSessionHasErrors(['video.src' => 'The Video field must be a link starting with https:// (or a path on this site starting with /).']);
    });

    it('rejects a list order that drops or invents items', function (array $items) {
        $this->actingAs($this->admin)
            ->put('/admin/content/home/howWeOperate/blocks', ['items' => $items])
            ->assertSessionHasErrors();

        expect(array_column(homeDraft()['howWeOperate']['blocks'], '_key'))->toBe(['chapter', 'infrastructure']);
    })->with([
        'missing item' => [[['key' => 'chapter', 'hidden' => false]]],
        'unknown item' => [[['key' => 'chapter', 'hidden' => false], ['key' => 'other', 'hidden' => false]]],
    ]);
});

describe('items', function () {
    it('adds an empty item and opens it', function () {
        $response = $this->actingAs($this->admin)->post('/admin/content/home/howWeOperate/blocks');

        $blocks = homeDraft()['howWeOperate']['blocks'];
        $key = $blocks[2]['_key'];

        $response->assertRedirect("/admin/content/home/howWeOperate/blocks/{$key}");
        expect($blocks)->toHaveCount(3)
            ->and($blocks[2]['title'])->toBeNull()
            ->and($blocks[2]['_hidden'])->toBeFalse();
    });

    it('rejects a new item when the list is full', function () {
        $this->actingAs($this->admin)->post('/admin/content/home/howWeOperate/blocks');
        $this->actingAs($this->admin)->post('/admin/content/home/howWeOperate/blocks');

        $this->actingAs($this->admin)
            ->post('/admin/content/home/howWeOperate/blocks')
            ->assertSessionHasErrors(['items' => 'This list can have at most 4 items.']);

        expect(homeDraft()['howWeOperate']['blocks'])->toHaveCount(4);
    });

    it('removes an item and goes back to the list', function () {
        $this->actingAs($this->admin)
            ->delete('/admin/content/home/howWeOperate/blocks/chapter')
            ->assertRedirect('/admin/content/home/howWeOperate/blocks');

        expect(array_column(homeDraft()['howWeOperate']['blocks'], '_key'))->toBe(['infrastructure']);
    });

    it('rejects removing an item below the list minimum', function () {
        $schema = new class implements DefinesDocument
        {
            public static function document(): Document
            {
                return Document::global('team', [Field::list('people', [Field::text('name')])->min(1)]);
            }
        };
        config(['cms.documents' => [$schema::class]]);
        $document = CmsDocument::factory()->global()->create([
            'key' => 'team',
            'draft' => ['people' => [['_key' => 'only', 'name' => 'Only']]],
        ]);

        $this->actingAs($this->admin)
            ->delete('/admin/content/team/people/only')
            ->assertSessionHasErrors(['items' => 'This list needs at least 1 items.']);

        expect($document->fresh()->draft['people'])->toHaveCount(1);
    });

    it('only adds items to lists and only removes list items', function (string $method, string $path) {
        $this->actingAs($this->admin)->{$method}("/admin/content/home/{$path}")->assertNotFound();
    })->with([
        'add to a section' => ['post', 'hero'],
        'remove a section' => ['delete', 'hero'],
    ]);
});

describe('sections', function () {
    it('reorders and hides sections', function () {
        $sections = collect(homeDraft()['_sections'])->reverse()->values()
            ->map(fn (array $section) => ['key' => $section['key'], 'hidden' => $section['key'] === 'impact'])
            ->all();

        $this->actingAs($this->admin)
            ->put('/admin/content/home/_sections', ['sections' => $sections])
            ->assertSessionHasNoErrors();

        expect(homeDraft()['_sections'][0])->toBe(['key' => 'finalCta', 'hidden' => false])
            ->and(collect(homeDraft()['_sections'])->firstWhere('key', 'impact')['hidden'])->toBeTrue();
    });

    it('rejects a section order that skips sections', function () {
        $this->actingAs($this->admin)
            ->put('/admin/content/home/_sections', ['sections' => [['key' => 'hero', 'hidden' => false]]])
            ->assertSessionHasErrors('sections');
    });
});
