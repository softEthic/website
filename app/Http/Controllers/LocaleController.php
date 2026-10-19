<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
    /**
     * Remember the chosen language and go back to the previous page.
     */
    public function update(string $locale): RedirectResponse
    {
        /** @var list<string> $supportedLocales */
        $supportedLocales = config('app.supported_locales');

        abort_unless(in_array($locale, $supportedLocales, true), 404);

        return back()->withCookie(cookie()->forever(SetLocale::COOKIE, $locale));
    }
}
