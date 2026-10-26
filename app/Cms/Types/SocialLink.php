<?php

namespace App\Cms\Types;

use App\Cms\Schema\CmsType;
use App\Cms\Schema\Field;

/**
 * A link to one of CTM's social accounts; the platform picks the icon.
 */
class SocialLink implements CmsType
{
    public static function key(): string
    {
        return 'social-link';
    }

    public static function fields(): array
    {
        return [
            Field::select('platform', ['slack', 'github', 'facebook', 'linkedin', 'instagram'])->required(),
            Field::url('url')->required(),
        ];
    }
}
