<?php

namespace App\Cms;

use App\Cms\Schema\CmsType;
use App\Cms\Schema\DefinesDocument;
use App\Cms\Schema\Document;
use App\Cms\Schema\Field;
use InvalidArgumentException;

/**
 * Every CMS page and global registered in config/cms.php.
 */
class CmsSchema
{
    /**
     * @return array<string, Document> Keyed by document key, in registration order.
     */
    public function documents(): array
    {
        /** @var list<class-string<DefinesDocument>> $classes */
        $classes = config('cms.documents', []);

        $documents = [];

        foreach ($classes as $class) {
            $document = $class::document();

            if (isset($documents[$document->key])) {
                throw new InvalidArgumentException("The CMS document key [{$document->key}] is registered twice.");
            }

            $documents[$document->key] = $document;
        }

        return $documents;
    }

    public function find(string $key): ?Document
    {
        return $this->documents()[$key] ?? null;
    }

    public function get(string $key): Document
    {
        return $this->find($key) ?? throw new InvalidArgumentException("No CMS document is registered with the key [{$key}].");
    }

    /**
     * Reusable types used anywhere in the registered documents.
     *
     * @return array<string, class-string<CmsType>> Keyed by type key.
     */
    public function types(): array
    {
        $types = [];

        foreach ($this->documents() as $document) {
            $this->collectTypes($document->fields, $types);
        }

        ksort($types);

        return $types;
    }

    /**
     * @param  list<Field>  $fields
     * @param  array<string, class-string<CmsType>>  $types
     */
    private function collectTypes(array $fields, array &$types): void
    {
        foreach ($fields as $field) {
            if ($field->typeClass !== null) {
                $types[$field->typeClass::key()] = $field->typeClass;
            }

            $this->collectTypes($field->fields, $types);
        }
    }
}
