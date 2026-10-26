<?php

use App\Cms\ContentResolver;
use Tests\Fixtures\Cms\ExamplePage;

require_once __DIR__.'/../../Fixtures/Cms/helpers.php';

function resolveExample(array $content, string $locale = 'en'): array
{
    return app(ContentResolver::class)->resolve(ExamplePage::document(), $content, $locale);
}

it('resolves translated fields to the requested language', function () {
    expect(resolveExample(exampleCmsContent(), 'fr')['hero']['title'])->toBe('Bâtissez avec nous');
});

it('falls back to English when the French text is missing', function () {
    expect(resolveExample(exampleCmsContent(), 'fr')['hero']['subtitle'])->toBe('Every Tuesday.');
});

it('orders sections as the editor arranged them and leaves out hidden ones', function () {
    $content = resolveExample(exampleCmsContent());

    expect($content['sections'])->toBe(['features', 'hero'])
        ->and($content)->not->toHaveKey('links');
});

it('lists sections in schema order when no order is stored', function () {
    expect(resolveExample([])['sections'])->toBe(['hero', 'features', 'links']);
});

it('adds sections the stored order does not mention yet after the others', function () {
    $content = resolveExample(['_sections' => [['key' => 'links', 'hidden' => false]]]);

    expect($content['sections'])->toBe(['links', 'hero', 'features']);
});

it('removes hidden list items and exposes each item key', function () {
    $items = resolveExample(exampleCmsContent())['features']['items'];

    expect(array_column($items, 'key'))->toBe(['a', 'c'])
        ->and($items[0])->toBe(['key' => 'a', 'title' => 'Collaboration', 'highlighted' => true, 'order' => 1]);
});

it('renders Markdown as HTML and strips raw HTML', function () {
    $html = resolveExample(exampleCmsContent())['features']['intro'];

    expect($html)->toContain('<strong>Open</strong>')
        ->not->toContain('<script>');
});

it('resolves images, videos and reusable types in the requested language', function () {
    $hero = resolveExample(exampleCmsContent(), 'fr')['hero'];

    expect($hero['image'])->toBe(['src' => '/images/hero.jpg', 'alt' => 'Bénévoles'])
        ->and($hero['video'])->toBe(['src' => 'https://www.youtube.com/embed/abc', 'poster' => null])
        ->and($hero['cta'])->toBe(['label' => 'Rejoindre', 'url' => 'https://example.test/register']);
});

it('keeps plain fields outside sections', function () {
    $content = resolveExample(exampleCmsContent());

    expect($content['slug'])->toBe('example')
        ->and($content['theme'])->toBe('dark')
        ->and($content['seo'])->toBe(['title' => 'Example', 'notes' => null]);
});

it('returns empty values for missing content, with required text as an empty string', function () {
    $content = resolveExample([]);

    expect($content['hero'])->toBe([
        'title' => '',
        'subtitle' => null,
        'image' => null,
        'video' => null,
        'cta' => ['label' => '', 'url' => ''],
    ])
        ->and($content['features']['items'])->toBe([])
        ->and($content['theme'])->toBeNull();
});
