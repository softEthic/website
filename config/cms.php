<?php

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
    'documents' => [],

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
