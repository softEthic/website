<?php

namespace App\Cms\Pages;

use App\Cms\Schema\DefinesDocument;
use App\Cms\Schema\Document;
use App\Cms\Schema\Field;
use App\Cms\Types\Seo;

/**
 * The Volunteer page (LND-VOL).
 */
class Volunteer implements DefinesDocument
{
    public static function document(): Document
    {
        return Document::page('volunteer', [
            Field::section('whyVolunteer', [
                Field::translatedText('heading')->required(),
                Field::list('benefits', [
                    Field::translatedText('title')->required()->max(80),
                    Field::translatedTextarea('body'),
                ])->max(8),
            ]),
            Field::section('howToJoin', [
                Field::translatedText('heading')->required(),
                Field::list('steps', [
                    Field::translatedText('title')->required()->max(80),
                    Field::translatedTextarea('body'),
                ])->max(6),
            ]),
            Field::section('skillsWeNeed', [
                Field::translatedText('heading')->required(),
                Field::translatedTextarea('intro'),
            ]),
            Field::section('faq', [
                Field::translatedText('heading')->required(),
                Field::list('questions', [
                    Field::translatedText('question')->required()->max(160),
                    Field::markdown('answer'),
                ])->max(20),
            ]),
            Field::section('callToAction', [
                Field::translatedText('heading')->required(),
                Field::translatedText('buttonLabel')->required()->max(40),
            ]),
            Field::type('seo', Seo::class),
        ], route: 'volunteer');
    }
}
