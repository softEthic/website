<?php

namespace App\Cms\Editor;

use App\Cms\Schema\Field;
use App\Enums\CmsFieldType;
use App\Support\Translation;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;

/**
 * Editor labels for documents, fields, select options and list items, in the
 * admin's language (lang/{locale}/cms.php). Missing labels fall back to a
 * readable form of the name.
 */
class CmsLabels
{
    public static function document(string $key): string
    {
        return self::translate("cms.documents.{$key}", $key);
    }

    public static function field(string $name): string
    {
        return self::translate("cms.fields.{$name}", $name);
    }

    /**
     * Optional help shown under a field in the editor, e.g. where it appears on
     * the site, from `cms.help.{document}.{path}` such as `cms.help.site.meetup.startTime`.
     */
    public static function help(string $path): ?string
    {
        $help = Lang::has("cms.help.{$path}") ? __("cms.help.{$path}") : null;

        // A path that names a group (e.g. `site.meetup`) has no help of its own.
        return is_string($help) ? $help : null;
    }

    public static function option(string $value): string
    {
        return self::translate("cms.options.{$value}", $value);
    }

    /**
     * Field names that best describe a list item, in order of preference.
     */
    private const array SUMMARY_FIELDS = ['title', 'name', 'label', 'question', 'platform'];

    /**
     * A short summary of a list item: its title (or another describing field,
     * then the first non-empty text field), or "Item 3".
     */
    public static function item(Field $list, mixed $item, int $index): string
    {
        $item = is_array($item) ? $item : [];
        $fields = $list->fields;

        usort($fields, fn (Field $a, Field $b): int => self::summaryRank($a) <=> self::summaryRank($b));

        foreach ($fields as $field) {
            $value = $item[$field->name] ?? null;

            $text = match ($field->type) {
                CmsFieldType::Text, CmsFieldType::Url, CmsFieldType::Email => is_string($value) ? $value : '',
                CmsFieldType::TranslatedText => is_array($value) || is_string($value) ? Translation::from($value)->in() : '',
                CmsFieldType::Select => is_string($value) ? self::option($value) : '',
                default => '',
            };

            if ($text !== '') {
                return Str::limit($text, 60);
            }
        }

        return __('admin.content.item', ['number' => $index + 1]);
    }

    /**
     * The label to use in validation messages for a rule key such as
     * `howWeOperate.blocks.*.image.src`: the last field name in it.
     */
    public static function attribute(string $ruleKey): string
    {
        $segments = array_values(array_filter(
            explode('.', $ruleKey),
            fn (string $segment): bool => $segment !== '*' && ! is_numeric($segment),
        ));

        if (($segments[0] ?? null) === '_sections') {
            return __('admin.content.sections');
        }

        while (count($segments) > 1 && in_array(end($segments), ['src', 'alt', 'poster', '_key', '_hidden'], true)) {
            array_pop($segments);
        }

        return self::field((string) end($segments));
    }

    private static function summaryRank(Field $field): int
    {
        $rank = array_search($field->name, self::SUMMARY_FIELDS, true);

        return $rank === false ? count(self::SUMMARY_FIELDS) : $rank;
    }

    private static function translate(string $key, string $name): string
    {
        return Lang::has($key) ? __($key) : Str::headline($name);
    }
}
