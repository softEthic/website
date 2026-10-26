<?php

namespace App\Cms;

use App\Cms\Schema\Document;
use App\Cms\Schema\Field;
use App\Enums\CmsFieldType;
use App\Rules\TranslatedText;
use Illuminate\Validation\Rule;

/**
 * Builds Laravel validation rules for a document's stored content from its
 * schema, e.g. `features.items.*.title`. Used to validate default content
 * and, later, what admins save in the CMS editor.
 */
class SchemaRules
{
    private const int DEFAULT_TEXT_MAX = 255;

    private const int DEFAULT_TEXTAREA_MAX = 2000;

    private const int DEFAULT_MARKDOWN_MAX = 20000;

    private const int URL_MAX = 2048;

    /**
     * @return array<string, list<mixed>>
     */
    public function for(Document $document): array
    {
        $rules = [];

        if ($document->hasSections()) {
            $sectionKeys = array_map(fn (Field $section): string => $section->name, $document->sections());

            $rules['_sections'] = ['nullable', 'array'];
            $rules['_sections.*.key'] = ['required', 'string', 'distinct', Rule::in($sectionKeys)];
            $rules['_sections.*.hidden'] = ['boolean'];
        }

        foreach ($document->fields as $field) {
            $this->addRules($field, $field->name, $rules);
        }

        return $rules;
    }

    /**
     * @param  array<string, list<mixed>>  $rules
     */
    private function addRules(Field $field, string $path, array &$rules): void
    {
        $presence = $field->required ? 'required' : 'nullable';

        switch ($field->type) {
            case CmsFieldType::Text:
            case CmsFieldType::Textarea:
                $default = $field->type === CmsFieldType::Text ? self::DEFAULT_TEXT_MAX : self::DEFAULT_TEXTAREA_MAX;
                $rules[$path] = [$presence, 'string', 'max:'.($field->max ?? $default)];
                break;

            case CmsFieldType::TranslatedText:
            case CmsFieldType::TranslatedTextarea:
            case CmsFieldType::Markdown:
                $default = match ($field->type) {
                    CmsFieldType::TranslatedText => self::DEFAULT_TEXT_MAX,
                    CmsFieldType::TranslatedTextarea => self::DEFAULT_TEXTAREA_MAX,
                    default => self::DEFAULT_MARKDOWN_MAX,
                };
                $rules[$path] = [$presence, new TranslatedText($field->max ?? $default, requiresFallbackLocale: $field->required)];
                break;

            case CmsFieldType::Url:
                $rules[$path] = [$presence, 'string', 'url', 'max:'.self::URL_MAX];
                break;

            case CmsFieldType::Email:
                $rules[$path] = [$presence, 'string', 'email', 'max:'.self::DEFAULT_TEXT_MAX];
                break;

            case CmsFieldType::Select:
                $rules[$path] = [$presence, 'string', Rule::in($field->options)];
                break;

            case CmsFieldType::Number:
                $rules[$path] = [$presence, 'numeric'];
                break;

            case CmsFieldType::Boolean:
                $rules[$path] = [$presence, 'boolean'];
                break;

            case CmsFieldType::Image:
                $rules[$path] = [$presence, 'array'];
                $rules["{$path}.src"] = [$field->required ? 'required' : 'nullable', 'string', 'max:'.self::URL_MAX];
                $rules["{$path}.alt"] = ['nullable', new TranslatedText(self::DEFAULT_TEXT_MAX, requiresFallbackLocale: false)];
                break;

            case CmsFieldType::Video:
                $rules[$path] = [$presence, 'array'];
                $rules["{$path}.src"] = [$field->required ? 'required' : 'nullable', 'string', 'max:'.self::URL_MAX];
                $rules["{$path}.poster"] = ['nullable', 'string', 'max:'.self::URL_MAX];
                break;

            case CmsFieldType::Group:
            case CmsFieldType::Type:
            case CmsFieldType::Section:
                $rules[$path] = [$presence, 'array'];
                foreach ($field->fields as $child) {
                    $this->addRules($child, "{$path}.{$child->name}", $rules);
                }
                break;

            case CmsFieldType::List:
                $listRules = [$field->required || $field->min !== null ? 'required' : 'nullable', 'array', 'list'];
                if ($field->min !== null) {
                    $listRules[] = 'min:'.$field->min;
                }
                if ($field->max !== null) {
                    $listRules[] = 'max:'.$field->max;
                }
                $rules[$path] = $listRules;
                $rules["{$path}.*._key"] = ['required', 'string', 'max:64', 'distinct'];
                $rules["{$path}.*._hidden"] = ['boolean'];
                foreach ($field->fields as $child) {
                    $this->addRules($child, "{$path}.*.{$child->name}", $rules);
                }
                break;
        }
    }
}
