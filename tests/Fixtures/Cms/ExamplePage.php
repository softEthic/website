<?php

namespace Tests\Fixtures\Cms;

use App\Cms\Schema\DefinesDocument;
use App\Cms\Schema\Document;
use App\Cms\Schema\Field;

/**
 * A page using every CMS field type, for tests.
 */
class ExamplePage implements DefinesDocument
{
    public static function document(): Document
    {
        return Document::page('example', [
            Field::section('hero', [
                Field::translatedText('title')->required()->max(60),
                Field::translatedTextarea('subtitle'),
                Field::image('image'),
                Field::video('video'),
                Field::type('cta', ExampleLink::class),
            ]),
            Field::section('features', [
                Field::markdown('intro'),
                Field::list('items', [
                    Field::translatedText('title')->required(),
                    Field::boolean('highlighted'),
                    Field::number('order'),
                ])->max(3),
            ]),
            Field::section('links', [
                Field::list('items', ExampleLink::class),
            ]),
            Field::text('slug'),
            Field::select('theme', ['light', 'dark']),
            Field::email('contact'),
            Field::group('seo', [
                Field::translatedText('title'),
                Field::textarea('notes'),
            ]),
        ]);
    }
}
