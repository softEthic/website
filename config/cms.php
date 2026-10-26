<?php

use App\Cms\Globals\Announcement;
use App\Cms\Globals\Site;
use App\Cms\Pages\About;
use App\Cms\Pages\Contact;
use App\Cms\Pages\Home;
use App\Cms\Pages\Legal\CodeOfConduct;
use App\Cms\Pages\Legal\IntellectualProperty;
use App\Cms\Pages\Legal\MembershipTerms;
use App\Cms\Pages\Legal\Nda;
use App\Cms\Pages\Legal\Privacy;
use App\Cms\Pages\Playbook;
use App\Cms\Pages\Volunteer;
use App\Cms\Schema\DefinesDocument;

return [

    /*
    |--------------------------------------------------------------------------
    | CMS documents
    |--------------------------------------------------------------------------
    |
    | Every page and global editable in the admin CMS. Each class implements
    | DefinesDocument and returns its schema; default content lives in
    | database/cms/{key}.json. After changing a schema, run
    | `php artisan cms:types` to regenerate the TypeScript types.
    |
    */

    /** @var list<class-string<DefinesDocument>> */
    'documents' => [
        // Pages
        Home::class,
        About::class,
        Volunteer::class,
        Contact::class,
        CodeOfConduct::class,
        Privacy::class,
        IntellectualProperty::class,
        Nda::class,
        MembershipTerms::class,
        Playbook::class,

        // Globals
        Site::class,
        Announcement::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Default content
    |--------------------------------------------------------------------------
    |
    | Folder with one {key}.json file of default EN/FR content per document,
    | published by the CmsSeeder for documents that don't exist yet.
    |
    */

    'content_path' => database_path('cms'),

];
