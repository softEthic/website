<?php

namespace App\Cms\Globals;

use App\Cms\Schema\DefinesDocument;
use App\Cms\Schema\Document;
use App\Cms\Schema\Field;
use App\Cms\Types\SocialLink;

/**
 * Site-wide settings shared with every page as `cms.site` (DATA-CMS-04).
 */
class Site implements DefinesDocument
{
    public static function document(): Document
    {
        return Document::global('site', [
            Field::group('meetup', [
                Field::select('day', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'])->required(),
                Field::text('startTime')->required()->max(5),
                Field::text('endTime')->max(5),
                Field::translatedText('location')->required(),
                Field::text('address'),
                Field::url('mapUrl'),
            ]),
            Field::email('contactEmail'),
            Field::url('slackInviteUrl'),
            Field::list('socials', SocialLink::class)->max(8),
        ]);
    }
}
