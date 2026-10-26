<?php

namespace Tests\Fixtures\Cms;

use App\Cms\Schema\DefinesDocument;
use App\Cms\Schema\Document;
use App\Cms\Schema\Field;

class ExampleGlobal implements DefinesDocument
{
    public static function document(): Document
    {
        return Document::global('example-site', [
            Field::email('contactEmail')->required(),
        ]);
    }
}
