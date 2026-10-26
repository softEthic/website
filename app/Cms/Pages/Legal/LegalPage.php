<?php

namespace App\Cms\Pages\Legal;

use App\Cms\Schema\DefinesDocument;
use App\Cms\Schema\Document;
use App\Cms\Schema\Field;

/**
 * The five documents members accept when they join (LND-LEGAL-01, DATA-USER-02).
 * Each subclass only names its key.
 */
abstract class LegalPage implements DefinesDocument
{
    abstract protected static function key(): string;

    public static function document(): Document
    {
        return Document::page(static::key(), [
            Field::translatedText('title')->required(),
            Field::text('version')->required()->max(20),
            Field::markdown('body'),
        ], route: 'legal.'.static::key());
    }
}
