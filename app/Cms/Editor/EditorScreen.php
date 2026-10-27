<?php

namespace App\Cms\Editor;

use App\Cms\Schema\Document;
use App\Cms\Schema\Field;
use App\Cms\SectionOrder;
use App\Enums\CmsFieldType;
use App\Models\CmsDocument;
use Illuminate\Support\Arr;

/**
 * Props for the editor page (`admin/content/edit`): everything the frontend
 * needs to render one node, already laid out, so it never reads the schema.
 */
class EditorScreen
{
    /**
     * @return array<string, mixed>
     */
    public static function for(CmsDocument $model, CmsNode $node): array
    {
        $document = $node->document;
        $content = $model->draft;

        return [
            'document' => [
                'key' => $document->key,
                'label' => CmsLabels::document($document->key),
                'kind' => $document->kind->value,
                'hasDraftChanges' => $model->hasUnpublishedChanges(),
                'publishedAt' => $model->published_at?->toIso8601String(),
                'publishedBy' => $model->publisher?->name,
                'version' => $model->updated_at?->format('U.u'),
            ],
            'path' => $node->path(),
            'breadcrumbs' => $node->breadcrumbs,
            'tree' => self::tree($document, $document->fields, $content, ''),
            'screen' => $node->isList() ? self::listScreen($node, $content) : self::formScreen($node, $content),
            'problems' => PublishCheck::problems($document, $content),
        ];
    }

    /**
     * @param  array<string, mixed>  $content
     * @return array<string, mixed>
     */
    private static function formScreen(CmsNode $node, array $content): array
    {
        $formPath = $node->formPath();
        $object = $formPath === [] ? $content : Arr::get($content, implode('.', $formPath));
        $object = is_array($object) ? $object : [];
        $prefix = $node->isSingleField() ? implode('/', array_slice($node->segments, 0, -1)) : $node->path();
        $helpPath = implode('.', [$node->document->key, ...array_filter($formPath, 'is_string')]);

        $fields = [];

        foreach ($node->fields() as $field) {
            if ($node->isDocument() && $field->type === CmsFieldType::Section) {
                continue;
            }

            $path = ltrim("{$prefix}/{$field->name}", '/');

            $fields[] = match (true) {
                EditorFields::isSimple($field) => self::input($field, $helpPath),
                EditorFields::isInline($field) => [
                    'kind' => 'fieldset',
                    'name' => $field->name,
                    'label' => CmsLabels::field($field->name),
                    'path' => $path,
                    'fields' => array_map(fn (Field $child): array => self::input($child, "{$helpPath}.{$field->name}"), $field->fields),
                ],
                default => [
                    'kind' => 'link',
                    'name' => $field->name,
                    'label' => CmsLabels::field($field->name),
                    'path' => $path,
                    'type' => $field->type->value,
                    'count' => $field->type === CmsFieldType::List ? count(self::items($object[$field->name] ?? null)) : null,
                ],
            };
        }

        return [
            'kind' => 'form',
            'fields' => $fields,
            'values' => ContentValues::forEditor($node->fields(), $object),
            'sections' => $node->isDocument() && $node->document->hasSections()
                ? array_map(fn (array $section): array => [
                    'key' => $section['key'],
                    'label' => CmsLabels::field($section['key']),
                    'path' => $section['key'],
                    'hidden' => $section['hidden'],
                ], SectionOrder::for($node->document, $content))
                : null,
        ];
    }

    /**
     * @param  array<string, mixed>  $content
     * @return array<string, mixed>
     */
    private static function listScreen(CmsNode $node, array $content): array
    {
        /** @var Field $list */
        $list = $node->field;
        $items = self::items(Arr::get($content, implode('.', $node->dataPath)));

        return [
            'kind' => 'list',
            'items' => array_map(fn (array $item, int $index): array => [
                'key' => $item['_key'],
                'label' => CmsLabels::item($list, $item, $index),
                'path' => "{$node->path()}/{$item['_key']}",
                'hidden' => ($item['_hidden'] ?? false) === true,
            ], $items, array_keys($items)),
            'min' => $list->min,
            'max' => $list->max,
        ];
    }

    /**
     * @param  string  $helpPath  Where the field's object sits, for its help text (e.g. `site.meetup`).
     * @return array<string, mixed>
     */
    private static function input(Field $field, string $helpPath): array
    {
        return [
            'kind' => 'input',
            'name' => $field->name,
            'label' => CmsLabels::field($field->name),
            'help' => CmsLabels::help("{$helpPath}.{$field->name}"),
            'type' => $field->type->value,
            'required' => $field->required,
            'max' => $field->max,
            'options' => $field->type === CmsFieldType::Select
                ? array_map(fn (string $option): array => ['value' => $option, 'label' => CmsLabels::option($option)], $field->options)
                : null,
        ];
    }

    /**
     * Every screen of the document except single fields, for the outline sidebar.
     *
     * @param  list<Field>  $fields
     * @param  array<array-key, mixed>  $object
     * @return list<array<string, mixed>>
     */
    private static function tree(?Document $document, array $fields, array $object, string $prefix): array
    {
        $nodes = [];
        $hidden = [];

        if ($document?->hasSections()) {
            $order = SectionOrder::for($document, $object);
            $hidden = array_column($order, 'hidden', 'key');
            $sections = array_column($document->sections(), null, 'name');
            $fields = [
                ...array_map(fn (array $section): Field => $sections[$section['key']], $order),
                ...array_filter($fields, fn (Field $field): bool => $field->type !== CmsFieldType::Section),
            ];
        }

        foreach ($fields as $field) {
            if (! EditorFields::isNavigable($field)) {
                continue;
            }

            $path = ltrim("{$prefix}/{$field->name}", '/');
            $value = $object[$field->name] ?? null;
            $items = self::items($value);

            $nodes[] = [
                'label' => CmsLabels::field($field->name),
                'path' => $path,
                'kind' => $field->type->value,
                'hidden' => $hidden[$field->name] ?? false,
                'children' => $field->type === CmsFieldType::List
                    ? array_map(fn (array $item, int $index): array => [
                        'label' => CmsLabels::item($field, $item, $index),
                        'path' => "{$path}/{$item['_key']}",
                        'kind' => 'item',
                        'hidden' => ($item['_hidden'] ?? false) === true,
                        'children' => self::tree(null, $field->fields, $item, "{$path}/{$item['_key']}"),
                    ], $items, array_keys($items))
                    : self::tree(null, $field->fields, is_array($value) ? $value : [], $path),
            ];
        }

        return $nodes;
    }

    /**
     * Stored list items that have a key.
     *
     * @return list<array<string, mixed>>
     */
    private static function items(mixed $value): array
    {
        return array_values(array_filter(
            is_array($value) ? $value : [],
            fn (mixed $item): bool => is_array($item) && is_string($item['_key'] ?? null),
        ));
    }
}
