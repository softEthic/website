<?php

namespace App\Cms\Editor;

use App\Cms\Schema\Field;
use App\Models\CmsDocument;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/**
 * Changes a document's draft from the editor. Visitors keep seeing the
 * published content until the draft is published.
 */
class ContentEditor
{
    /**
     * Save a form: the node's simple fields and inline groups.
     *
     * @param  array<string, mixed>  $input  Validated input keyed by field name.
     */
    public function saveFields(CmsDocument $model, CmsNode $node, array $input, ?User $by): void
    {
        $content = $model->draft;

        foreach (EditorFields::editable($node->fields()) as $field) {
            Arr::set($content, $this->key([...$node->formPath(), $field->name]), ContentValues::fromInput($field, $input[$field->name] ?? null));
        }

        $this->save($model, $content, $by);
    }

    /**
     * Reorder and show/hide a list's items.
     *
     * @param  list<array{key: string, hidden: bool}>  $order  Every item, in the new order.
     */
    public function saveItems(CmsDocument $model, CmsNode $node, array $order, ?User $by): void
    {
        $content = $model->draft;
        $items = array_column($this->items($content, $node), null, '_key');

        Arr::set($content, $this->key($node->dataPath), array_map(
            fn (array $entry): array => ['_hidden' => $entry['hidden']] + $items[$entry['key']],
            $order,
        ));

        $this->save($model, $content, $by);
    }

    /**
     * Add an empty item at the end of a list.
     *
     * @return string The new item's key.
     */
    public function addItem(CmsDocument $model, CmsNode $node, ?User $by): string
    {
        $content = $model->draft;
        $items = $this->items($content, $node);
        $keys = array_column($items, '_key');

        do {
            $key = Str::lower(Str::random(6));
        } while (in_array($key, $keys, true));

        /** @var Field $list */
        $list = $node->field;
        $item = ['_key' => $key, '_hidden' => false];

        foreach ($list->fields as $field) {
            $item[$field->name] = null;
        }

        Arr::set($content, $this->key($node->dataPath), [...$items, $item]);

        $this->save($model, $content, $by);

        return $key;
    }

    /**
     * Remove a list item.
     */
    public function removeItem(CmsDocument $model, CmsNode $node, ?User $by): void
    {
        $index = $node->itemIndex();

        if ($index === null) {
            return;
        }

        $content = $model->draft;
        $listPath = array_slice($node->dataPath, 0, -1);

        $items = Arr::get($content, $this->key($listPath));
        $items = is_array($items) ? array_values($items) : [];
        array_splice($items, $index, 1);

        Arr::set($content, $this->key($listPath), $items);

        $this->save($model, $content, $by);
    }

    /**
     * Reorder and show/hide a page's sections.
     *
     * @param  list<array{key: string, hidden: bool}>  $sections
     */
    public function saveSections(CmsDocument $model, array $sections, ?User $by): void
    {
        $this->save($model, ['_sections' => $sections] + $model->draft, $by);
    }

    /**
     * Throw away the draft and go back to the published content.
     */
    public function discard(CmsDocument $model, ?User $by): void
    {
        $this->save($model, $model->published ?? [], $by);
    }

    /**
     * Items of the list at a node.
     *
     * @param  array<string, mixed>  $content
     * @return list<array<string, mixed>>
     */
    public function items(array $content, CmsNode $node): array
    {
        $items = Arr::get($content, $this->key($node->dataPath));

        return is_array($items) ? array_values($items) : [];
    }

    /**
     * @param  list<string|int>  $path
     */
    private function key(array $path): string
    {
        return implode('.', $path);
    }

    /**
     * @param  array<string, mixed>  $content
     */
    private function save(CmsDocument $model, array $content, ?User $by): void
    {
        $model->forceFill(['draft' => $content, 'updated_by' => $by?->id])->save();
    }
}
