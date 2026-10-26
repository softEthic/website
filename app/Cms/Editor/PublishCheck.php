<?php

namespace App\Cms\Editor;

use App\Cms\Schema\Document;
use App\Cms\SchemaRules;
use Illuminate\Support\Facades\Validator;

/**
 * What must be fixed in a draft before it can be published, with a link to
 * the field in the editor.
 */
class PublishCheck
{
    /**
     * @param  array<string, mixed>  $content  The draft.
     * @return list<array{path: string, label: string, message: string}>
     */
    public static function problems(Document $document, array $content): array
    {
        $rules = app(SchemaRules::class)->for($document);

        $validator = Validator::make($content, $rules, attributes: array_map(
            CmsLabels::attribute(...),
            array_combine(array_keys($rules), array_keys($rules)),
        ));

        $problems = [];

        foreach ($validator->errors()->messages() as $key => $messages) {
            $path = CmsPath::forContentKey($document, $content, $key);
            $node = CmsPath::resolve($document, $content, $path);

            $problems[] = [
                'path' => $path,
                'label' => implode(' › ', array_column(array_slice($node->breadcrumbs ?? [], 1), 'label')),
                'message' => $messages[0],
            ];
        }

        return $problems;
    }
}
