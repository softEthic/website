<?php

use App\Cms\Cms;
use App\Models\CmsDocument;
use Illuminate\Support\Facades\App;
use Tests\Fixtures\Cms\ExampleGlobal;
use Tests\Fixtures\Cms\ExamplePage;

require_once __DIR__.'/../../Fixtures/Cms/helpers.php';

beforeEach(function () {
    config(['cms.documents' => [ExamplePage::class, ExampleGlobal::class]]);
});

it('returns published page content in the current language', function () {
    CmsDocument::factory()->published(exampleCmsContent())->create(['key' => 'example']);
    App::setLocale('fr');

    expect(app(Cms::class)->page('example')['hero']['title'])->toBe('Bâtissez avec nous');
});

it('keeps showing the published content until the draft is published', function () {
    $document = CmsDocument::factory()->published(exampleCmsContent())->create(['key' => 'example']);
    $cms = app(Cms::class);
    expect($cms->page('example')['slug'])->toBe('example');

    $document->update(['draft' => ['slug' => 'changed'] + exampleCmsContent()]);
    $before = $cms->page('example')['slug'];
    $document->publish();

    expect($before)->toBe('example')
        ->and($cms->page('example')['slug'])->toBe('changed');
});

it('returns empty content in schema order when the document does not exist yet', function () {
    $content = app(Cms::class)->page('example');

    expect($content['sections'])->toBe(['hero', 'features', 'links'])
        ->and($content['hero']['title'])->toBe('');
});

it('returns published globals', function () {
    CmsDocument::factory()->global()->published(['contactEmail' => 'hello@example.test'])->create(['key' => 'example-site']);

    expect(app(Cms::class)->global('example-site'))->toBe(['contactEmail' => 'hello@example.test']);
});

it('rejects reading a global as a page', function () {
    app(Cms::class)->page('example-site');
})->throws(InvalidArgumentException::class);

it('rejects documents that are not registered', function () {
    app(Cms::class)->page('missing');
})->throws(InvalidArgumentException::class);
