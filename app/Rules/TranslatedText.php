<?php

namespace App\Rules;

use App\Casts\AsTranslation;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * Validates bilingual input submitted as `{"en": "...", "fr": "..."}` for a
 * field stored with the {@see AsTranslation} cast.
 *
 * English (the fallback locale) is required unless `requiresFallbackLocale`
 * is false; French is optional and falls back to English when displayed.
 */
class TranslatedText implements ValidationRule
{
    public function __construct(
        private readonly int $maxLength = 255,
        private readonly bool $requiresFallbackLocale = true,
    ) {}

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_array($value)) {
            $fail('validation.translated_text.array')->translate();

            return;
        }

        /** @var list<string> $supportedLocales */
        $supportedLocales = config('app.supported_locales');

        foreach ($value as $locale => $text) {
            if (! in_array($locale, $supportedLocales, true)) {
                $fail('validation.translated_text.locale')->translate();

                return;
            }

            if ($text !== null && ! is_string($text)) {
                $fail('validation.translated_text.array')->translate();

                return;
            }

            if (is_string($text) && mb_strlen($text) > $this->maxLength) {
                $fail('validation.translated_text.max')->translate([
                    'locale' => strtoupper($locale),
                    'max' => (string) $this->maxLength,
                ]);
            }
        }

        $fallbackLocale = config('app.fallback_locale');

        if ($this->requiresFallbackLocale && blank($value[$fallbackLocale] ?? null)) {
            $fail('validation.translated_text.required')->translate();
        }
    }
}
