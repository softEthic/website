<?php

namespace App\Cms;

use App\Cms\Schema\Document;
use App\Cms\Schema\Field;
use App\Enums\CmsFieldType;
use App\Support\Translation;
use Illuminate\Support\Str;

/**
 * Turns stored CMS content into what a page renders, for one locale:
 * translated fields become the visitor's language (English fallback),
 * Markdown becomes safe HTML, hidden sections and list items are removed,
 * and sections come out in the editor's order.
 */
class ContentResolver
{
    /**
     * @param  array<string, mixed>  $data  Stored content (a document's `published` or `draft`).
     * @return array<string, mixed>
     */
    public function resolve(Document $document, array $data, string $locale): array
    {
        $content = [];

        if ($document->hasSections()) {
            $content['sections'] = $this->visibleSections($document, $data);
        }

        foreach ($document->fields as $field) {
            if ($field->type === CmsFieldType::Section && ! in_array($field->name, $content['sections'] ?? [], true)) {
                continue;
            }

            $content[$field->name] = $this->resolveField($field, $data[$field->name] ?? null, $locale);
        }

        return $content;
    }

    /**
     * Section keys in the editor's order, without hidden ones. Sections the
     * stored order doesn't mention yet (e.g. newly added) follow in schema order.
     *
     * @param  array<string, mixed>  $data
     * @return list<string>
     */
    private function visibleSections(Document $document, array $data): array
    {
        $known = array_map(fn (Field $section): string => $section->name, $document->sections());
        $stored = is_array($data['_sections'] ?? null) ? $data['_sections'] : [];

        $ordered = [];
        $hidden = [];

        foreach ($stored as $entry) {
            $key = is_array($entry) ? ($entry['key'] ?? null) : null;

            if (! is_string($key) || ! in_array($key, $known, true) || in_array($key, $ordered, true) || in_array($key, $hidden, true)) {
                continue;
            }

            if (($entry['hidden'] ?? false) === true) {
                $hidden[] = $key;
            } else {
                $ordered[] = $key;
            }
        }

        foreach ($known as $key) {
            if (! in_array($key, $ordered, true) && ! in_array($key, $hidden, true)) {
                $ordered[] = $key;
            }
        }

        return $ordered;
    }

    private function resolveField(Field $field, mixed $value, string $locale): mixed
    {
        return match ($field->type) {
            CmsFieldType::Text, CmsFieldType::Textarea, CmsFieldType::Url, CmsFieldType::Email, CmsFieldType::Select => $this->text($field, is_string($value) ? $value : null),
            CmsFieldType::TranslatedText, CmsFieldType::TranslatedTextarea => $this->text($field, $this->translate($value, $locale)),
            CmsFieldType::Markdown => $this->markdown($field, $this->translate($value, $locale)),
            CmsFieldType::Number => is_int($value) || is_float($value) ? $value : null,
            CmsFieldType::Boolean => $value === true,
            CmsFieldType::Image => $this->image($value, $locale),
            CmsFieldType::Video => $this->video($value),
            CmsFieldType::Group, CmsFieldType::Type, CmsFieldType::Section => $this->object($field->fields, $value, $locale),
            CmsFieldType::List => $this->list($field, $value, $locale),
        };
    }

    /**
     * @param  list<Field>  $fields
     * @return array<string, mixed>
     */
    private function object(array $fields, mixed $value, string $locale): array
    {
        $value = is_array($value) ? $value : [];
        $resolved = [];

        foreach ($fields as $field) {
            $resolved[$field->name] = $this->resolveField($field, $value[$field->name] ?? null, $locale);
        }

        return $resolved;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function list(Field $field, mixed $value, string $locale): array
    {
        $items = [];

        foreach (is_array($value) ? array_values($value) : [] as $index => $item) {
            if (! is_array($item) || ($item['_hidden'] ?? false) === true) {
                continue;
            }

            $key = $item['_key'] ?? null;

            $items[] = ['key' => is_string($key) && $key !== '' ? $key : (string) $index]
                + $this->object($field->fields, $item, $locale);
        }

        return $items;
    }

    private function translate(mixed $value, string $locale): ?string
    {
        if (! is_array($value) && ! is_string($value)) {
            return null;
        }

        $text = Translation::from(is_string($value) ? [config('app.fallback_locale') => $value] : $value)->in($locale);

        return $text === '' ? null : $text;
    }

    /**
     * Required text always resolves to a string so pages can rely on it.
     */
    private function text(Field $field, ?string $value): ?string
    {
        if ($value === null || $value === '') {
            return $field->required ? '' : null;
        }

        return $value;
    }

    private function markdown(Field $field, ?string $value): ?string
    {
        if ($value === null) {
            return $field->required ? '' : null;
        }

        return Str::markdown($value, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }

    /**
     * @return array{src: string, alt: string|null}|null
     */
    private function image(mixed $value, string $locale): ?array
    {
        if (! is_array($value) || ! is_string($value['src'] ?? null) || $value['src'] === '') {
            return null;
        }

        return ['src' => $value['src'], 'alt' => $this->translate($value['alt'] ?? null, $locale)];
    }

    /**
     * @return array{src: string, poster: string|null}|null
     */
    private function video(mixed $value): ?array
    {
        if (! is_array($value) || ! is_string($value['src'] ?? null) || $value['src'] === '') {
            return null;
        }

        $poster = $value['poster'] ?? null;

        return ['src' => $value['src'], 'poster' => is_string($poster) && $poster !== '' ? $poster : null];
    }
}
