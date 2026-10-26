<?php

namespace App\Cms\Schema;

use App\Enums\CmsDocumentKind;
use App\Enums\CmsFieldType;

/**
 * The schema of one CMS page or global.
 */
final class Document
{
    /**
     * @param  list<Field>  $fields  Sections and/or plain fields, in their default order.
     * @param  string|null  $route  Name of the route that shows the page (used to preview drafts).
     */
    private function __construct(
        public readonly string $key,
        public readonly CmsDocumentKind $kind,
        public readonly array $fields,
        public readonly ?string $route = null,
    ) {}

    /**
     * @param  list<Field>  $fields
     * @param  string|null  $route  Name of the route that shows the page, e.g. `about`.
     */
    public static function page(string $key, array $fields, ?string $route = null): self
    {
        return new self($key, CmsDocumentKind::Page, $fields, $route);
    }

    /**
     * @param  list<Field>  $fields
     */
    public static function global(string $key, array $fields): self
    {
        return new self($key, CmsDocumentKind::Global, $fields);
    }

    /**
     * Sections editors can hide and reorder, in their default order.
     *
     * @return list<Field>
     */
    public function sections(): array
    {
        return array_values(array_filter(
            $this->fields,
            fn (Field $field): bool => $field->type === CmsFieldType::Section,
        ));
    }

    public function hasSections(): bool
    {
        return $this->sections() !== [];
    }
}
