<?php

namespace Database\Seeders;

use App\Cms\CmsSchema;
use App\Cms\SchemaRules;
use App\Models\CmsDocument;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

/**
 * Publishes the default content in database/cms/{key}.json (config `cms.content_path`) for every CMS
 * document that doesn't exist yet. Content admins already edited is never
 * overwritten; `php artisan migrate:fresh --seed` starts from the defaults.
 */
class CmsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(CmsSchema $schema, SchemaRules $rules): void
    {
        $folder = config('cms.content_path');
        $folder = is_string($folder) ? $folder : database_path('cms');

        foreach ($schema->documents() as $key => $document) {
            $path = "{$folder}/{$key}.json";

            if (! is_file($path) || CmsDocument::query()->where('key', $key)->exists()) {
                continue;
            }

            $content = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);

            if (! is_array($content)) {
                throw new RuntimeException("{$path} must contain a JSON object.");
            }

            $validator = Validator::make($content, $rules->for($document));

            if ($validator->fails()) {
                throw new RuntimeException("{$path} does not match its schema: ".implode(' ', $validator->errors()->all()));
            }

            CmsDocument::query()->create([
                'key' => $key,
                'kind' => $document->kind,
                'draft' => $content,
            ])->publish();
        }
    }
}
