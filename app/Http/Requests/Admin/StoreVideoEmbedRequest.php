<?php

namespace App\Http\Requests\Admin;

use App\Rules\VideoEmbedUrl;
use Illuminate\Foundation\Http\FormRequest;

/**
 * A YouTube or Vimeo link for the media library.
 */
class StoreVideoEmbedRequest extends FormRequest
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
            'url' => ['required', 'string', 'max:2048', new VideoEmbedUrl],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['url' => __('admin.media.link')];
    }
}
