<?php

use App\Support\Translation;
use Illuminate\Support\Facades\App;

it('returns the text in the current language', function () {
    App::setLocale('fr');

    $translation = Translation::from(['en' => 'Open data', 'fr' => 'Données ouvertes']);

    expect($translation->in())->toBe('Données ouvertes')
        ->and((string) $translation)->toBe('Données ouvertes');
});

it('falls back to English when the current language is missing', function () {
    App::setLocale('fr');

    $translation = Translation::from(['en' => 'Open data']);

    expect($translation->in())->toBe('Open data');
});

it('returns an empty string when no language has text', function () {
    expect(Translation::from(null)->in())->toBe('');
});

it('returns the text for a specific language', function () {
    $translation = Translation::from(['en' => 'Open data', 'fr' => 'Données ouvertes']);

    expect($translation->in('fr'))->toBe('Données ouvertes');
});

it('treats empty text as missing', function () {
    $translation = Translation::from(['en' => 'Open data', 'fr' => '']);

    expect($translation->has('fr'))->toBeFalse()
        ->and($translation->all())->toBe(['en' => 'Open data']);
});

it('lists the supported languages that still need a translation', function () {
    expect(Translation::from(['en' => 'Open data'])->missing())->toBe(['fr'])
        ->and(Translation::from(['en' => 'Open data', 'fr' => 'Données ouvertes'])->missing())->toBe([]);
});

it('stores a plain string under the current language', function () {
    App::setLocale('fr');

    expect(Translation::from('Données ouvertes')->all())->toBe(['fr' => 'Données ouvertes']);
});

it('returns an updated copy without changing the original', function () {
    $original = Translation::from(['en' => 'Open data']);

    $updated = $original->with('fr', 'Données ouvertes');

    expect($updated->all())->toBe(['en' => 'Open data', 'fr' => 'Données ouvertes'])
        ->and($original->all())->toBe(['en' => 'Open data']);
});

it('removes a language when given empty text', function () {
    $translation = Translation::from(['en' => 'Open data', 'fr' => 'Données ouvertes']);

    expect($translation->with('fr', '')->all())->toBe(['en' => 'Open data']);
});

it('rejects values that are not text keyed by language', function (array $value) {
    Translation::from($value);
})->with([
    'numeric keys' => [['Open data']],
    'non-text value' => [['en' => ['nested']]],
])->throws(InvalidArgumentException::class);
