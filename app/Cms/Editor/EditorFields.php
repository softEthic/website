<?php

namespace App\Cms\Editor;

use App\Cms\Schema\Field;
use App\Enums\CmsFieldType;

/**
 * How the editor shows each field in a form: simple fields are inputs,
 * small groups and types are inline fieldsets, everything else (sections,
 * lists, groups that hold lists) is a link to its own screen.
 */
class EditorFields
{
    /**
     * A field with a single input (text, translated text, image, …).
     */
    public static function isSimple(Field $field): bool
    {
        return ! $field->type->isObject() && $field->type !== CmsFieldType::List;
    }

    /**
     * A group or reusable type made only of simple fields, edited inline in its parent's form.
     */
    public static function isInline(Field $field): bool
    {
        return in_array($field->type, [CmsFieldType::Group, CmsFieldType::Type], true)
            && array_all($field->fields, fn (Field $child): bool => self::isSimple($child));
    }

    /**
     * Fields saved by a form: simple fields and inline groups.
     *
     * @param  list<Field>  $fields
     * @return list<Field>
     */
    public static function editable(array $fields): array
    {
        return array_values(array_filter($fields, fn (Field $field): bool => self::isSimple($field) || self::isInline($field)));
    }

    /**
     * Whether the editor gives the field its own screen.
     */
    public static function isNavigable(Field $field): bool
    {
        return ! self::isSimple($field);
    }
}
