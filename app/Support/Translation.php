<?php

namespace App\Support;

use Illuminate\Support\Facades\App;
use InvalidArgumentException;
use JsonSerializable;
use Stringable;

/**
 * A piece of database content in every supported language, e.g.
 * `{"en": "Open data", "fr": "Données ouvertes"}`.
 *
 * Reading it as a string gives the current locale, falling back to the
 * fallback locale (English) when that translation is missing.
 */
final class Translation implements JsonSerializable, Stringable
{
    /**
     * @param  array<string, string>  $values  Non-empty text keyed by locale.
     */
    private function __construct(private readonly array $values) {}

    /**
     * Build a translation from stored or submitted data.
     *
     * @param  self|array<array-key, mixed>|string|null  $value  An array keyed by locale, or a
     *                                                           string for the current locale.
     */
    public static function from(self|array|string|null $value): self
    {
        if ($value instanceof self) {
            return $value;
        }

        if ($value === null) {
            return new self([]);
        }

        if (is_string($value)) {
            return (new self([]))->with(App::currentLocale(), $value);
        }

        $values = [];

        foreach ($value as $locale => $text) {
            if (! is_string($locale) || ! ($text === null || is_string($text))) {
                throw new InvalidArgumentException('A translation must be text keyed by locale.');
            }

            if ($text !== null && $text !== '') {
                $values[$locale] = $text;
            }
        }

        return new self($values);
    }

    /**
     * The text in the given locale (default: current), falling back to the fallback locale.
     */
    public function in(?string $locale = null): string
    {
        $locale ??= App::currentLocale();

        return $this->values[$locale] ?? $this->values[self::fallbackLocale()] ?? '';
    }

    /**
     * Whether a translation exists for the given locale, without falling back.
     */
    public function has(string $locale): bool
    {
        return isset($this->values[$locale]);
    }

    /**
     * Supported locales that have no translation yet (e.g. to show "French missing").
     *
     * @return list<string>
     */
    public function missing(): array
    {
        /** @var list<string> $supportedLocales */
        $supportedLocales = config('app.supported_locales');

        return array_values(array_filter(
            $supportedLocales,
            fn (string $locale): bool => ! $this->has($locale),
        ));
    }

    /**
     * A copy with the given locale's text replaced (empty text removes it).
     */
    public function with(string $locale, ?string $text): self
    {
        $values = $this->values;

        if ($text === null || $text === '') {
            unset($values[$locale]);
        } else {
            $values[$locale] = $text;
        }

        return new self($values);
    }

    /**
     * Every translation keyed by locale, e.g. for admin edit forms.
     *
     * @return array<string, string>
     */
    public function all(): array
    {
        return $this->values;
    }

    public function isEmpty(): bool
    {
        return $this->values === [];
    }

    public function __toString(): string
    {
        return $this->in();
    }

    public function jsonSerialize(): string
    {
        return $this->in();
    }

    private static function fallbackLocale(): string
    {
        $fallbackLocale = config('app.fallback_locale');

        return is_string($fallbackLocale) ? $fallbackLocale : 'en';
    }
}
