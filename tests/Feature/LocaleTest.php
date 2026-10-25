<?php

use App\Http\Middleware\SetLocale;
use App\Support\Translations;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;

test('pages are in English by default', function () {
    $this->get('/')
        ->assertInertia(fn (Assert $page) => $page
            ->where('locale', 'en')
            ->where('supportedLocales', ['en', 'fr'])
            ->where('translations.nav.landing.home', 'Home'));
});

test('visitors can switch to French', function () {
    $this->from('/about')
        ->post(route('locale.update', 'fr'))
        ->assertRedirect('/about')
        ->assertCookie(SetLocale::COOKIE, 'fr');
});

test('the locale cookie translates the shared strings', function () {
    $this->withCookie(SetLocale::COOKIE, 'fr')
        ->get('/')
        ->assertInertia(fn (Assert $page) => $page
            ->where('locale', 'fr')
            ->where('translations.nav.landing.home', 'Accueil'));
});

test('unsupported locales are rejected', function () {
    $this->post(route('locale.update', 'de'))->assertNotFound();
});

test('an unsupported locale cookie falls back to English', function () {
    $this->withCookie(SetLocale::COOKIE, 'de')
        ->get('/')
        ->assertInertia(fn (Assert $page) => $page->where('locale', 'en'));
});

test('every English translation key also exists in French', function () {
    $flatten = fn (string $locale) => collect(Translations::FRONTEND_GROUPS)
        ->flatMap(fn (string $group) => collect(Arr::dot(trans($group, [], $locale)))
            ->keys()
            ->map(fn (string $key) => "{$group}.{$key}"))
        ->sort()
        ->values()
        ->all();

    expect($flatten('fr'))->toBe($flatten('en'));
});

test('validation errors are shown in the visitor\'s language', function (string $locale, string $message) {
    Route::post('/_test/locale-validation', fn (Request $request) => $request->validate([
        'email' => ['required', 'email'],
    ]))->middleware('web');

    $this->withCookie(SetLocale::COOKIE, $locale)
        ->from('/contact')
        ->post('/_test/locale-validation', [])
        ->assertRedirect('/contact')
        ->assertSessionHasErrors(['email' => $message]);
})->with([
    'English' => ['en', 'The email field is required.'],
    'French' => ['fr', 'Le champ adresse courriel est obligatoire.'],
]);

test('every Laravel message in English also exists in French', function (string $group) {
    $keys = fn (string $locale) => collect(Arr::dot(trans($group, [], $locale)))
        ->keys()
        ->reject(fn (string $key) => str_starts_with($key, 'attributes') || str_starts_with($key, 'custom'))
        ->sort()
        ->values()
        ->all();

    expect($keys('fr'))->toBe($keys('en'));
})->with(['auth', 'pagination', 'passwords', 'validation']);
