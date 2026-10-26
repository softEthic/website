<?php

namespace App\Cms\Types;

use App\Cms\Schema\CmsType;
use App\Cms\Schema\Field;

/**
 * Search and link-preview details for a page (used by PLT-APP-12).
 */
class Seo implements CmsType
{
    public static function key(): string
    {
        return 'seo';
    }

    public static function fields(): array
    {
        return [
            Field::translatedText('title')->max(70),
            Field::translatedTextarea('description')->max(200),
            Field::image('image'),
        ];
    }
}
