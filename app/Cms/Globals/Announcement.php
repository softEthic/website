<?php

namespace App\Cms\Globals;

use App\Cms\Schema\DefinesDocument;
use App\Cms\Schema\Document;
use App\Cms\Schema\Field;

/**
 * The optional banner above every landing page, shared as `cms.announcement` (DATA-CMS-04).
 */
class Announcement implements DefinesDocument
{
    public static function document(): Document
    {
        return Document::global('announcement', [
            Field::boolean('enabled'),
            Field::translatedText('text')->max(160),
            Field::translatedText('linkLabel')->max(40),
            Field::url('linkUrl'),
        ]);
    }
}
