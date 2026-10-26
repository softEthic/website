<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * A YouTube or Vimeo video link. {@see toEmbedUrl()} turns any of their
 * link formats into the URL to put in an iframe.
 */
class VideoEmbedUrl implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || self::toEmbedUrl($value) === null) {
            $fail('validation.video_embed_url')->translate();
        }
    }

    /**
     * The embed URL for a YouTube (privacy-enhanced) or Vimeo link, or null
     * for anything else.
     */
    public static function toEmbedUrl(string $url): ?string
    {
        $parts = parse_url(trim($url));

        if (! is_array($parts) || ! in_array($parts['scheme'] ?? null, ['http', 'https'], true)) {
            return null;
        }

        $host = preg_replace('/^(www\.|m\.)/', '', strtolower($parts['host'] ?? '')) ?? '';
        $path = $parts['path'] ?? '';
        parse_str($parts['query'] ?? '', $query);

        $id = match (true) {
            $host === 'youtu.be' => trim($path, '/'),
            in_array($host, ['youtube.com', 'youtube-nocookie.com'], true) => is_string($query['v'] ?? null)
                ? $query['v']
                : (preg_match('#^/(embed|shorts|live)/([^/]+)#', $path, $matches) === 1 ? $matches[2] : ''),
            default => null,
        };

        if ($id !== null) {
            return preg_match('/^[A-Za-z0-9_-]{6,20}$/', $id) === 1 ? "https://www.youtube-nocookie.com/embed/{$id}" : null;
        }

        if (in_array($host, ['vimeo.com', 'player.vimeo.com'], true) && preg_match('#/(\d{5,12})(?:/|$)#', $path, $matches) === 1) {
            return "https://player.vimeo.com/video/{$matches[1]}";
        }

        return null;
    }
}
