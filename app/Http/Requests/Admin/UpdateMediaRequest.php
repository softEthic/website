<?php

namespace App\Http\Requests\Admin;

use App\Rules\TranslatedText;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Alt text for a media library item, in every language.
 */
class UpdateMediaRequest extends FormRequest
{
    /**
     * Admins only; enforced by the `admin` route middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'alt' => ['nullable', new TranslatedText(255, requiresFallbackLocale: false)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['alt' => __('admin.media.alt')];
    }
}
