<?php

use App\Cms\CmsSchema;
use App\Cms\Schema\Field;
use Illuminate\Support\Facades\Lang;

/**
 * @param  list<Field>  $fields
 * @return list<Field>
 */
function allCmsFields(array $fields): array
{
    return array_merge(...array_map(fn (Field $field): array => [$field, ...allCmsFields($field->fields)], $fields), ...[[]]);
}

test('every document, field and option in the schema has an editor label in each language', function (string $locale) {
    $missing = [];

    foreach (app(CmsSchema::class)->documents() as $document) {
        $keys = ["cms.documents.{$document->key}"];

        foreach (allCmsFields($document->fields) as $field) {
            $keys[] = "cms.fields.{$field->name}";

            foreach ($field->options as $option) {
                $keys[] = "cms.options.{$option}";
            }
        }

        foreach ($keys as $key) {
            if (! Lang::hasForLocale($key, $locale)) {
                $missing[] = $key;
            }
        }
    }

    expect(array_values(array_unique($missing)))->toBe([]);
})->with(['en', 'fr']);
