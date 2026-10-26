<?php

namespace App\Cms\Editor;

use App\Cms\Schema\Field;
use App\Enums\CmsFieldType;
use App\Support\Translation;

/**
 * Converts stored CMS values to what the editor's inputs show, and validated
 * form input back to the stored shape (e.g. "12" → 12, "" → null,
 * `{"en": "Hi", "fr": null}` → `{"en": "Hi"}`).
 */
class ContentValues
{
    /**
     * Values for a form's editable fields, keyed by field name.
     *
     * @param  list<Field>  $fields
     * @param  array<array-key, mixed>  $object  The stored object holding the fields.
     * @return array<string, mixed>
     */
    public static function forEditor(array $fields, array $object): array
    {
        $values = [];

        foreach (EditorFields::editable($fields) as $field) {
            $values[$field->name] = self::editorValue($field, $object[$field->name] ?? null);
        }

        return $values;
    }

    /**
     * The stored value for validated input of a simple field or an inline group.
     */
    public static function fromInput(Field $field, mixed $input): mixed
    {
        return match ($field->type) {
            CmsFieldType::Text, CmsFieldType::Textarea, CmsFieldType::Url, CmsFieldType::Email, CmsFieldType::Select => self::string($input),
            CmsFieldType::TranslatedText, CmsFieldType::TranslatedTextarea, CmsFieldType::Markdown => self::translation($input),
            CmsFieldType::Number => is_numeric($input) ? $input + 0 : null,
            CmsFieldType::Boolean => filter_var($input, FILTER_VALIDATE_BOOLEAN),
            CmsFieldType::Image => self::media($input, 'alt'),
            CmsFieldType::Video => self::media($input, 'poster'),
            CmsFieldType::Group, CmsFieldType::Type, CmsFieldType::Section => self::object($field->fields, $input),
            CmsFieldType::List => $input,
        };
    }

    private static function editorValue(Field $field, mixed $value): mixed
    {
        return match ($field->type) {
            CmsFieldType::TranslatedText, CmsFieldType::TranslatedTextarea, CmsFieldType::Markdown => self::translation($value) ?? (object) [],
            CmsFieldType::Boolean => $value === true,
            CmsFieldType::Image => [
                'src' => is_array($value) ? self::string($value['src'] ?? null) : null,
                'alt' => (is_array($value) ? self::translation($value['alt'] ?? null) : null) ?? (object) [],
            ],
            CmsFieldType::Video => [
                'src' => is_array($value) ? self::string($value['src'] ?? null) : null,
                'poster' => is_array($value) ? self::string($value['poster'] ?? null) : null,
            ],
            CmsFieldType::Group, CmsFieldType::Type => self::forEditor($field->fields, is_array($value) ? $value : []),
            default => is_string($value) || is_int($value) || is_float($value) ? $value : null,
        };
    }

    private static function string(mixed $value): ?string
    {
        return is_string($value) && trim($value) !== '' ? $value : null;
    }

    /**
     * @return array<string, string>|null
     */
    private static function translation(mixed $value): ?array
    {
        if (! is_array($value) && ! is_string($value)) {
            return null;
        }

        $values = Translation::from(is_string($value) ? [config('app.fallback_locale') => $value] : $value)->all();

        return $values === [] ? null : $values;
    }

    /**
     * An image (`{src, alt}`) or video (`{src, poster}`); null without a source.
     *
     * @return array<string, mixed>|null
     */
    private static function media(mixed $input, string $extra): ?array
    {
        $src = is_array($input) ? self::string($input['src'] ?? null) : null;

        if ($src === null) {
            return null;
        }

        return [
            'src' => $src,
            $extra => $extra === 'alt' ? self::translation($input['alt'] ?? null) : self::string($input['poster'] ?? null),
        ];
    }

    /**
     * @param  list<Field>  $fields
     * @return array<string, mixed>
     */
    private static function object(array $fields, mixed $input): array
    {
        $input = is_array($input) ? $input : [];
        $object = [];

        foreach ($fields as $field) {
            $object[$field->name] = self::fromInput($field, $input[$field->name] ?? null);
        }

        return $object;
    }
}
