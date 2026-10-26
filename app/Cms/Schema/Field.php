<?php

namespace App\Cms\Schema;

use App\Enums\CmsFieldType;
use InvalidArgumentException;

/**
 * One field of a CMS document, built fluently:
 *
 *     Field::translatedText('title')->required()->max(120)
 *     Field::list('features', [Field::translatedText('title'), Field::image('image')])->max(6)
 *     Field::type('cta', Link::class)
 *     Field::section('hero', [...])
 *
 * Every page, global and reusable type is made of these.
 */
final class Field
{
    /**
     * @param  list<Field>  $fields  Nested fields (groups, types, sections, list items).
     * @param  class-string<CmsType>|null  $typeClass  Reusable type used by `type()` fields and typed lists.
     * @param  list<string>  $options  Allowed values for `select()` fields.
     */
    private function __construct(
        public readonly string $name,
        public readonly CmsFieldType $type,
        public readonly array $fields = [],
        public readonly ?string $typeClass = null,
        public readonly array $options = [],
        public readonly bool $required = false,
        public readonly ?int $max = null,
        public readonly ?int $min = null,
    ) {}

    public static function text(string $name): self
    {
        return new self($name, CmsFieldType::Text);
    }

    public static function textarea(string $name): self
    {
        return new self($name, CmsFieldType::Textarea);
    }

    /**
     * Single-line text in every supported language.
     */
    public static function translatedText(string $name): self
    {
        return new self($name, CmsFieldType::TranslatedText);
    }

    /**
     * Multi-line text in every supported language.
     */
    public static function translatedTextarea(string $name): self
    {
        return new self($name, CmsFieldType::TranslatedTextarea);
    }

    /**
     * Rich text written as Markdown in every supported language, rendered to safe HTML.
     */
    public static function markdown(string $name): self
    {
        return new self($name, CmsFieldType::Markdown);
    }

    public static function number(string $name): self
    {
        return new self($name, CmsFieldType::Number);
    }

    public static function boolean(string $name): self
    {
        return new self($name, CmsFieldType::Boolean);
    }

    /**
     * @param  list<string>  $options
     */
    public static function select(string $name, array $options): self
    {
        if ($options === []) {
            throw new InvalidArgumentException("The [{$name}] select field needs at least one option.");
        }

        return new self($name, CmsFieldType::Select, options: $options);
    }

    public static function url(string $name): self
    {
        return new self($name, CmsFieldType::Url);
    }

    public static function email(string $name): self
    {
        return new self($name, CmsFieldType::Email);
    }

    /**
     * An image: `{src, alt}` with alt text in every supported language.
     */
    public static function image(string $name): self
    {
        return new self($name, CmsFieldType::Image);
    }

    /**
     * A video: `{src, poster}`, where `src` is an embed URL or a file.
     */
    public static function video(string $name): self
    {
        return new self($name, CmsFieldType::Video);
    }

    /**
     * A nested object.
     *
     * @param  list<Field>  $fields
     */
    public static function group(string $name, array $fields): self
    {
        return new self($name, CmsFieldType::Group, $fields);
    }

    /**
     * A nested object using a reusable type (e.g. `Link::class`).
     *
     * @param  class-string<CmsType>  $typeClass
     */
    public static function type(string $name, string $typeClass): self
    {
        return new self($name, CmsFieldType::Type, $typeClass::fields(), $typeClass);
    }

    /**
     * A list editors can add to, edit, remove from, reorder and hide items in.
     *
     * @param  list<Field>|class-string<CmsType>  $of  The fields of each item, or a reusable type.
     */
    public static function list(string $name, array|string $of): self
    {
        if (is_string($of)) {
            return new self($name, CmsFieldType::List, $of::fields(), $of);
        }

        return new self($name, CmsFieldType::List, $of);
    }

    /**
     * A top-level block of a page that editors can hide and reorder.
     *
     * @param  list<Field>  $fields
     */
    public static function section(string $name, array $fields): self
    {
        return new self($name, CmsFieldType::Section, $fields);
    }

    public function required(): self
    {
        return $this->with(required: true);
    }

    /**
     * Maximum text length, or maximum number of list items.
     */
    public function max(int $max): self
    {
        return $this->with(max: $max);
    }

    /**
     * Minimum number of list items.
     */
    public function min(int $min): self
    {
        return $this->with(min: $min);
    }

    private function with(?bool $required = null, ?int $max = null, ?int $min = null): self
    {
        return new self(
            $this->name,
            $this->type,
            $this->fields,
            $this->typeClass,
            $this->options,
            $required ?? $this->required,
            $max ?? $this->max,
            $min ?? $this->min,
        );
    }
}
