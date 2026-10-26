<?php

namespace App\Cms\Schema;

/**
 * A reusable group of fields (e.g. a link) that pages and globals can use
 * with `Field::type()` or `Field::list()`.
 */
interface CmsType
{
    /**
     * Name used for the generated TypeScript type, e.g. `link` → `CmsLink`.
     */
    public static function key(): string;

    /**
     * @return list<Field>
     */
    public static function fields(): array;
}
