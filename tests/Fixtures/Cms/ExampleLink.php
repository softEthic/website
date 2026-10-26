<?php

namespace Tests\Fixtures\Cms;

use App\Cms\Schema\CmsType;
use App\Cms\Schema\Field;

class ExampleLink implements CmsType
{
    public static function key(): string
    {
        return 'example-link';
    }

    public static function fields(): array
    {
        return [
            Field::translatedText('label')->required(),
            Field::url('url')->required(),
        ];
    }
}
