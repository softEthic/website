<?php

namespace App\Cms\Editor;

use App\Cms\Schema\Document;
use App\Cms\Schema\Field;
use App\Enums\CmsFieldType;
use Illuminate\Support\Arr;

/**
 * Maps editor URLs to places in a document. Each segment walks one level
 * down the schema: a field name, or a list item's `_key` inside a list.
 *
 *     ''                               the document
 *     'howWeOperate'                   a section
 *     'howWeOperate/blocks'            a list
 *     'howWeOperate/blocks/chapter'    a list item
 *     'hero/title'                     one field
 */
class CmsPath
{
    /**
     * @param  array<string, mixed>  $content  The document's draft.
     * @return CmsNode|null Null when the path doesn't exist in the schema or the content.
     */
    public static function resolve(Document $document, array $content, string $path): ?CmsNode
    {
        $segments = $path === '' ? [] : explode('/', trim($path, '/'));

        $field = null;
        $isListItem = false;
        $dataPath = [];
        $walked = [];
        $breadcrumbs = [['label' => CmsLabels::document($document->key), 'path' => '']];

        foreach ($segments as $segment) {
            if ($field?->type === CmsFieldType::List && ! $isListItem) {
                $items = Arr::get($content, implode('.', $dataPath));
                $index = self::itemIndex($items, $segment);

                if ($index === null) {
                    return null;
                }

                $isListItem = true;
                $dataPath[] = $index;
                $label = CmsLabels::item($field, array_values($items)[$index], $index);
            } else {
                if ($field !== null && ! $isListItem && EditorFields::isSimple($field)) {
                    return null;
                }

                $field = self::child($field === null ? $document->fields : $field->fields, $segment);

                if ($field === null) {
                    return null;
                }

                $isListItem = false;
                $dataPath[] = $segment;
                $label = CmsLabels::field($segment);
            }

            $walked[] = $segment;
            $breadcrumbs[] = ['label' => $label, 'path' => implode('/', $walked)];
        }

        return new CmsNode($document, $field, $isListItem, $walked, $dataPath, $breadcrumbs);
    }

    /**
     * The editor path for a key in the content (e.g. a validation error key
     * such as `howWeOperate.blocks.0.title`), stopping at the first simple field.
     *
     * @param  array<string, mixed>  $content
     */
    public static function forContentKey(Document $document, array $content, string $key): string
    {
        $fields = $document->fields;
        $list = null;
        $dataPath = [];
        $segments = [];

        foreach (explode('.', $key) as $part) {
            if ($list !== null) {
                $item = Arr::get($content, implode('.', [...$dataPath, $part]));
                $itemKey = is_array($item) ? ($item['_key'] ?? null) : null;

                if (! is_string($itemKey)) {
                    break;
                }

                $dataPath[] = $part;
                $segments[] = $itemKey;
                $fields = $list->fields;
                $list = null;

                continue;
            }

            $field = self::child($fields, $part);

            if ($field === null) {
                break;
            }

            $dataPath[] = $part;
            $segments[] = $part;

            if (EditorFields::isSimple($field)) {
                break;
            }

            $fields = $field->fields;
            $list = $field->type === CmsFieldType::List ? $field : null;
        }

        return implode('/', $segments);
    }

    /**
     * @param  list<Field>  $fields
     */
    private static function child(array $fields, string $name): ?Field
    {
        return array_find($fields, fn (Field $field): bool => $field->name === $name);
    }

    private static function itemIndex(mixed $items, string $key): ?int
    {
        if (! is_array($items)) {
            return null;
        }

        foreach (array_values($items) as $index => $item) {
            if (is_array($item) && ($item['_key'] ?? null) === $key) {
                return $index;
            }
        }

        return null;
    }
}
