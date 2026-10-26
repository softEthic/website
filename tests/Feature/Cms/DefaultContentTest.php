<?php

use App\Cms\CmsSchema;
use App\Models\CmsDocument;
use Database\Seeders\CmsSeeder;

it('has default content for every registered document', function () {
    $missing = array_filter(
        array_keys(app(CmsSchema::class)->documents()),
        fn (string $key): bool => ! is_file(database_path("cms/{$key}.json")),
    );

    expect($missing)->toBe([]);
});

it('publishes valid default content for every registered document', function () {
    $this->seed(CmsSeeder::class);

    expect(CmsDocument::query()->whereNotNull('published')->pluck('key')->sort()->values()->all())
        ->toBe(collect(app(CmsSchema::class)->documents())->keys()->sort()->values()->all());
});
