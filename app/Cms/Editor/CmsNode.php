<?php

namespace App\Cms\Editor;

use App\Cms\Schema\Document;
use App\Cms\Schema\Field;
use App\Enums\CmsFieldType;

/**
 * One place in a document that the editor can open: the document itself, a
 * section, group, list, list item or a single field. Built by {@see CmsPath}.
 */
final class CmsNode
{
    /**
     * @param  Field|null  $field  The field at this place (the list field for a list item); null for the document.
     * @param  list<string>  $segments  URL segments from the document, e.g. `['howWeOperate', 'blocks', 'chapter']`.
     * @param  list<string|int>  $dataPath  Where the node is stored in the content, e.g. `['howWeOperate', 'blocks', 0]`.
     * @param  non-empty-list<array{label: string, path: string}>  $breadcrumbs  From the document down to this node.
     */
    public function __construct(
        public readonly Document $document,
        public readonly ?Field $field,
        public readonly bool $isListItem,
        public readonly array $segments,
        public readonly array $dataPath,
        public readonly array $breadcrumbs,
    ) {}

    public function path(): string
    {
        return implode('/', $this->segments);
    }

    public function label(): string
    {
        return $this->breadcrumbs[array_key_last($this->breadcrumbs)]['label'];
    }

    /**
     * Position of a list item in its list; null for anything else.
     */
    public function itemIndex(): ?int
    {
        $last = $this->dataPath === [] ? null : $this->dataPath[count($this->dataPath) - 1];

        return $this->isListItem && is_int($last) ? $last : null;
    }

    public function isDocument(): bool
    {
        return $this->field === null;
    }

    /**
     * A list screen (add, remove, reorder and hide items).
     */
    public function isList(): bool
    {
        return $this->field?->type === CmsFieldType::List && ! $this->isListItem;
    }

    /**
     * A single simple field opened on its own (deep link).
     */
    public function isSingleField(): bool
    {
        return $this->field !== null && ! $this->isListItem && EditorFields::isSimple($this->field);
    }

    /**
     * Fields shown in this node's form.
     *
     * @return list<Field>
     */
    public function fields(): array
    {
        return match (true) {
            $this->field === null => $this->document->fields,
            $this->isSingleField() => [$this->field],
            default => $this->field->fields,
        };
    }

    /**
     * Where the fields of {@see fields()} are stored: the node itself, or its
     * parent for a single field.
     *
     * @return list<string|int>
     */
    public function formPath(): array
    {
        return $this->isSingleField() ? array_slice($this->dataPath, 0, -1) : $this->dataPath;
    }
}
