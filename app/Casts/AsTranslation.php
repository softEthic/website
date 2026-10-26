<?php

namespace App\Casts;

use App\Support\Translation;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Contracts\Database\Eloquent\SerializesCastableAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use InvalidArgumentException;

/**
 * Stores bilingual content in a JSON column as `{"en": "...", "fr": "..."}`.
 *
 * - `$model->name` is a {@see Translation}; `(string) $model->name` gives the current locale.
 * - Assigning a string updates only the current locale; assigning an array or a
 *   Translation replaces every locale.
 * - `toArray()` / Inertia props receive the current locale's text; admin forms
 *   should send `$model->name->all()` instead.
 *
 * @implements CastsAttributes<Translation, Translation|array<string, string|null>|string|null>
 */
class AsTranslation implements CastsAttributes, SerializesCastableAttributes
{
    /**
     * Cast the given value.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?Translation
    {
        if ($value === null) {
            return null;
        }

        $decoded = is_string($value) ? json_decode($value, true) : $value;

        if (! is_array($decoded)) {
            throw new InvalidArgumentException("The [{$key}] attribute does not contain valid translation JSON.");
        }

        return Translation::from($decoded);
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_string($value)) {
            $current = $this->get($model, $key, $attributes[$key] ?? null, $attributes) ?? Translation::from(null);
            $value = $current->with(App::currentLocale(), $value);
        }

        return json_encode(Translation::from($value)->all(), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }

    /**
     * Get the serialized representation of the value.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function serialize(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return $value instanceof Translation ? $value->in() : null;
    }
}
