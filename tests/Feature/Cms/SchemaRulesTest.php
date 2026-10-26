<?php

use App\Cms\SchemaRules;
use Illuminate\Support\Facades\Validator;
use Tests\Fixtures\Cms\ExamplePage;

require_once __DIR__.'/../../Fixtures/Cms/helpers.php';

function validateExample(array $content): Illuminate\Validation\Validator
{
    return Validator::make($content, app(SchemaRules::class)->for(ExamplePage::document()));
}

it('accepts content that matches the schema', function () {
    expect(validateExample(exampleCmsContent())->errors()->all())->toBe([]);
});

it('rejects invalid content on the right field', function (string $path, mixed $value, string $errorKey) {
    $content = exampleCmsContent();
    data_set($content, $path, $value);

    expect(validateExample($content)->errors()->keys())->toContain($errorKey);
})->with([
    'missing required text' => ['hero.title', null, 'hero.title'],
    'text longer than its max' => ['hero.title', ['en' => str_repeat('a', 61)], 'hero.title'],
    'list item missing English' => ['features.items.0.title', ['fr' => 'Collaboration'], 'features.items.0.title'],
    'too many list items' => ['features.items', array_fill(0, 4, ['_key' => 'x', 'title' => ['en' => 'A']]), 'features.items'],
    'duplicate list item keys' => ['features.items.1._key', 'a', 'features.items.1._key'],
    'unknown section' => ['_sections.0.key', 'nope', '_sections.0.key'],
    'invalid url in a reusable type' => ['hero.cta.url', 'not a url', 'hero.cta.url'],
    'option not allowed' => ['theme', 'blue', 'theme'],
    'invalid email' => ['contact', 'nope', 'contact'],
    'non-numeric number' => ['features.items.0.order', 'first', 'features.items.0.order'],
]);
