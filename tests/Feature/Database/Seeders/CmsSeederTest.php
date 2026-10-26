<?php

use App\Models\CmsDocument;
use Database\Seeders\CmsSeeder;
use Tests\Fixtures\Cms\ExampleGlobal;
use Tests\Fixtures\Cms\ExamplePage;

beforeEach(function () {
    config([
        'cms.documents' => [ExamplePage::class, ExampleGlobal::class],
        'cms.content_path' => base_path('tests/Fixtures/Cms/content'),
    ]);
});

it('publishes the default content of every document', function () {
    $this->seed(CmsSeeder::class);

    expect(CmsDocument::query()->where('key', 'example')->sole()->published['slug'])->toBe('example')
        ->and(CmsDocument::query()->where('key', 'example-site')->sole()->published)->toBe(['contactEmail' => 'hello@example.test']);
});

it('does not overwrite content that already exists', function () {
    CmsDocument::factory()->global()->published(['contactEmail' => 'organizers@example.test'])->create(['key' => 'example-site']);

    $this->seed(CmsSeeder::class);

    expect(CmsDocument::query()->where('key', 'example-site')->sole()->published)->toBe(['contactEmail' => 'organizers@example.test']);
});

it('refuses default content that does not match the schema', function () {
    config(['cms.content_path' => base_path('tests/Fixtures/Cms/invalid-content')]);

    $this->seed(CmsSeeder::class);
})->throws(RuntimeException::class, 'example-site.json does not match its schema');
