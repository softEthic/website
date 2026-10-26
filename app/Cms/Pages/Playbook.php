<?php

namespace App\Cms\Pages;

use App\Cms\Schema\DefinesDocument;
use App\Cms\Schema\Document;
use App\Cms\Schema\Field;
use App\Cms\Types\Link;

/**
 * "How we work" in the member portal (MBR-PLAYBOOK-01).
 */
class Playbook implements DefinesDocument
{
    public static function document(): Document
    {
        return Document::page('playbook', [
            Field::section('intro', [
                Field::translatedText('heading')->required(),
                Field::markdown('body'),
            ]),
            Field::section('resources', [
                Field::translatedText('heading')->required(),
                Field::list('links', Link::class)->max(12),
            ]),
        ], route: 'member.playbook');
    }
}
