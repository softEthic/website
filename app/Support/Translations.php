<?php

namespace App\Support;

class Translations
{
    /**
     * Translation groups (files in lang/{locale}/) shared with the React frontend.
     *
     * @var list<string>
     */
    public const array FRONTEND_GROUPS = ['common', 'nav', 'pages', 'admin'];

    /**
     * Get the frontend translations for a locale, falling back to the
     * fallback locale for any key that hasn't been translated yet.
     *
     * @return array<string, mixed>
     */
    public static function forFrontend(string $locale): array
    {
        $fallbackLocale = config('app.fallback_locale');

        return collect(self::FRONTEND_GROUPS)
            ->mapWithKeys(fn (string $group) => [
                $group => array_replace_recursive(
                    self::group($group, is_string($fallbackLocale) ? $fallbackLocale : 'en'),
                    self::group($group, $locale),
                ),
            ])
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private static function group(string $group, string $locale): array
    {
        $lines = trans($group, [], $locale);

        return is_array($lines) ? $lines : [];
    }
}
