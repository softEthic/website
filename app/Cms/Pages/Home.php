<?php

namespace App\Cms\Pages;

use App\Cms\Schema\DefinesDocument;
use App\Cms\Schema\Document;
use App\Cms\Schema\Field;
use App\Cms\Types\Seo;

/**
 * The homepage (LND-HOME). Each section matches a component in
 * resources/js/components/landing/home/.
 */
class Home implements DefinesDocument
{
    public static function document(): Document
    {
        return Document::page('home', [
            Field::section('hero', [
                Field::translatedText('title')->required()->max(120),
                Field::translatedTextarea('quote')->max(300),
                Field::video('video'),
                Field::translatedText('videoCaption')->max(120),
            ]),
            Field::section('volunteerCta', [
                Field::translatedText('heading')->required(),
                Field::translatedText('title'),
                Field::translatedTextarea('body'),
                Field::image('image'),
                Field::translatedText('buttonLabel')->required()->max(40),
            ]),
            Field::section('howWeOperate', [
                Field::translatedText('heading')->required(),
                Field::list('blocks', [
                    Field::translatedText('eyebrow')->max(60),
                    Field::translatedText('title')->required(),
                    Field::translatedTextarea('body'),
                    Field::image('image'),
                    Field::video('video'),
                ])->max(4),
            ]),
            Field::section('whatDrivesUs', [
                Field::translatedText('eyebrow')->max(60),
                Field::translatedTextarea('heading')->required()->max(160),
                Field::translatedTextarea('subtitle'),
                Field::list('values', [
                    Field::translatedText('title')->required()->max(60),
                    Field::translatedTextarea('body'),
                ])->max(6),
            ]),
            Field::section('impact', [
                Field::translatedText('heading'),
                Field::translatedText('membersLabel')->required()->max(40),
                Field::translatedText('hoursLabel')->required()->max(40),
                Field::translatedText('projectsLabel')->required()->max(40),
            ]),
            Field::section('featuredProjects', [
                Field::translatedText('heading')->required(),
                Field::translatedText('seeAllLabel')->required()->max(40),
            ]),
            Field::section('upcomingEvents', [
                Field::translatedText('heading')->required(),
                Field::translatedText('archiveLabel')->required()->max(60),
                Field::translatedText('archiveDescription')->max(120),
            ]),
            Field::section('finalCta', [
                Field::translatedText('heading')->required(),
                Field::translatedText('buttonLabel')->required()->max(40),
            ]),
            Field::type('seo', Seo::class),
        ], route: 'home');
    }
}
