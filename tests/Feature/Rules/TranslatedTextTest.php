<?php

use App\Rules\TranslatedText;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Validator;

it('accepts English with or without French', function (array $name) {
    $validator = Validator::make(['name' => $name], ['name' => [new TranslatedText]]);

    expect($validator->passes())->toBeTrue();
})->with([
    'English only' => [['en' => 'Open data']],
    'English and French' => [['en' => 'Open data', 'fr' => 'Données ouvertes']],
    'empty French' => [['en' => 'Open data', 'fr' => null]],
]);

it('rejects a missing English version', function () {
    $validator = Validator::make(['name' => ['fr' => 'Données ouvertes']], ['name' => [new TranslatedText]]);

    expect($validator->errors()->first('name'))->toBe('The name field needs an English version.');
});

it('explains a missing English version in French for French visitors', function () {
    App::setLocale('fr');

    $validator = Validator::make(['name' => ['fr' => 'Données ouvertes']], ['name' => [new TranslatedText]]);

    expect($validator->errors()->first('name'))->toBe('Le champ nom doit avoir une version anglaise.');
});

it('allows a missing English version when the field is optional', function () {
    $validator = Validator::make(
        ['summary' => ['fr' => 'Un résumé']],
        ['summary' => [new TranslatedText(requiresFallbackLocale: false)]],
    );

    expect($validator->passes())->toBeTrue();
});

it('rejects languages the site does not support', function () {
    $validator = Validator::make(['name' => ['en' => 'Open data', 'de' => 'Offene Daten']], ['name' => [new TranslatedText]]);

    expect($validator->errors()->first('name'))->toBe('The name field contains an unsupported language.');
});

it('rejects input that is not text keyed by language', function (mixed $name) {
    $validator = Validator::make(['name' => $name], ['name' => [new TranslatedText]]);

    expect($validator->errors()->first('name'))->toBe('The name field must contain text for each language.');
})->with([
    'plain string' => ['Open data'],
    'nested value' => [['en' => ['Open data']]],
]);

it('rejects text longer than the limit and names the language', function () {
    $validator = Validator::make(
        ['name' => ['en' => 'Open data', 'fr' => str_repeat('a', 11)]],
        ['name' => [new TranslatedText(maxLength: 10)]],
    );

    expect($validator->errors()->first('name'))->toBe('The name field (FR) must not be greater than 10 characters.');
});
