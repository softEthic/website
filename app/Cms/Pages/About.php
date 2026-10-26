<?php

namespace App\Cms\Pages;

use App\Cms\Schema\DefinesDocument;
use App\Cms\Schema\Document;
use App\Cms\Schema\Field;
use App\Cms\Types\Seo;

/**
 * The About page (LND-ABOUT). Meetup day, time and place come from the `site` global.
 */
class About implements DefinesDocument
{
    public static function document(): Document
    {
        return Document::page('about', [
            Field::section('mission', [
                Field::translatedText('title')->required(),
                Field::markdown('body'),
                Field::image('image'),
            ]),
            Field::section('howWeMeet', [
                Field::translatedText('heading')->required(),
                Field::markdown('whatToExpect'),
            ]),
            Field::section('organizers', [
                Field::translatedText('heading')->required(),
                Field::list('people', [
                    Field::text('name')->required()->max(80),
                    Field::translatedText('role')->max(80),
                    Field::image('photo'),
                    Field::url('url'),
                ])->max(12),
            ]),
            Field::section('partners', [
                Field::translatedText('heading')->required(),
                Field::list('partners', [
                    Field::text('name')->required()->max(80),
                    Field::image('logo'),
                    Field::url('url'),
                ])->max(24),
            ]),
            Field::type('seo', Seo::class),
        ], route: 'about');
    }
}
