<?php

namespace App\Cms;

use App\Cms\Schema\Document;
use App\Cms\Schema\Field;

/**
 * A page's sections in the editor's order, read from the stored `_sections`
 * entry. Sections the stored order doesn't mention yet (e.g. newly added)
 * follow in schema order, visible; unknown or repeated keys are ignored.
 */
class SectionOrder
{
    /**
     * @param  array<string, mixed>  $content  Stored content (a document's `published` or `draft`).
     * @return list<array{key: string, hidden: bool}>
     */
    public static function for(Document $document, array $content): array
    {
        $known = array_map(fn (Field $section): string => $section->name, $document->sections());
        $stored = is_array($content['_sections'] ?? null) ? $content['_sections'] : [];

        $sections = [];

        foreach ($stored as $entry) {
            $key = is_array($entry) ? ($entry['key'] ?? null) : null;

            if (! is_string($key) || ! in_array($key, $known, true) || isset($sections[$key])) {
                continue;
            }

            $sections[$key] = ['key' => $key, 'hidden' => ($entry['hidden'] ?? false) === true];
        }

        foreach ($known as $key) {
            $sections[$key] ??= ['key' => $key, 'hidden' => false];
        }

        return array_values($sections);
    }
}
