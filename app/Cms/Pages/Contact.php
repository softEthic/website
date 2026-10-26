<?php

namespace App\Cms\Pages;

use App\Cms\Schema\DefinesDocument;
use App\Cms\Schema\Document;
use App\Cms\Schema\Field;
use App\Cms\Types\Seo;

/**
 * The Contact page (LND-CONTACT). Form labels are interface text in lang/;
 * meetup details and contact email come from the `site` global.
 */
class Contact implements DefinesDocument
{
    public static function document(): Document
    {
        return Document::page('contact', [
            Field::section('intro', [
                Field::translatedText('heading')->required(),
                Field::translatedTextarea('body'),
            ]),
            Field::section('location', [
                Field::translatedText('heading')->required(),
                Field::translatedTextarea('directions'),
            ]),
            Field::type('seo', Seo::class),
        ], route: 'contact');
    }
}
