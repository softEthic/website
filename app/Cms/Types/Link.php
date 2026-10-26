<?php

namespace App\Cms\Types;

use App\Cms\Schema\CmsType;
use App\Cms\Schema\Field;

/**
 * A labelled link to another site (resources, partners…).
 */
class Link implements CmsType
{
    public static function key(): string
    {
        return 'link';
    }

    public static function fields(): array
    {
        return [
            Field::translatedText('label')->required()->max(80),
            Field::url('url')->required(),
        ];
    }
}
