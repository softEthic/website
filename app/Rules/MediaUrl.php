<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * Where an image or video comes from: an http(s) URL or a path on this site
 * (`/images/hero.jpg`). Anything else, such as `javascript:` links, is refused.
 */
class MediaUrl implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('validation.media_url')->translate();

            return;
        }

        $isSitePath = str_starts_with($value, '/') && ! str_starts_with($value, '//');
        $isWebUrl = filter_var($value, FILTER_VALIDATE_URL) !== false
            && in_array(parse_url($value, PHP_URL_SCHEME), ['http', 'https'], true);

        if (! $isSitePath && ! $isWebUrl) {
            $fail('validation.media_url')->translate();
        }
    }
}
