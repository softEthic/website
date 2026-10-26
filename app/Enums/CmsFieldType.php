<?php

namespace App\Enums;

/**
 * The kinds of field a CMS schema can declare (see App\Cms\Schema\Field).
 */
enum CmsFieldType: string
{
    case Text = 'text';
    case Textarea = 'textarea';
    case TranslatedText = 'translated_text';
    case TranslatedTextarea = 'translated_textarea';
    case Markdown = 'markdown';
    case Number = 'number';
    case Boolean = 'boolean';
    case Select = 'select';
    case Url = 'url';
    case Email = 'email';
    case Image = 'image';
    case Video = 'video';
    case Group = 'group';
    case Type = 'type';
    case List = 'list';
    case Section = 'section';

    /**
     * Whether the field holds nested fields (groups, reusable types, sections).
     */
    public function isObject(): bool
    {
        return in_array($this, [self::Group, self::Type, self::Section], true);
    }

    /**
     * Whether the field stores text in every supported language.
     */
    public function isTranslated(): bool
    {
        return in_array($this, [self::TranslatedText, self::TranslatedTextarea, self::Markdown], true);
    }
}
