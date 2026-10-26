<?php

namespace App\Http\Requests\Admin;

use App\Enums\MediaType;
use App\Support\UploadRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * An image (jpg/png/webp ≤ 5 MB) or video (mp4 ≤ 20 MB) for the media library.
 */
class UploadMediaRequest extends FormRequest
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
            'type' => ['required', Rule::in([MediaType::Image->value, MediaType::Video->value])],
            'file' => ['required', UploadRules::for($this->mediaType())],
        ];
    }

    /**
     * Messages that say what is allowed, not only what went wrong.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $isVideo = $this->mediaType() === MediaType::Video;
        $limits = [
            'types' => strtoupper(implode(', ', $isVideo ? UploadRules::VIDEO_TYPES : UploadRules::IMAGE_TYPES)),
            'max' => $isVideo ? UploadRules::VIDEO_MAX_MB : UploadRules::IMAGE_MAX_MB,
        ];

        return [
            'file.max' => __('admin.media.errors.too_large', $limits),
            'file.mimes' => __('admin.media.errors.wrong_type', $limits),
            'file.image' => __('admin.media.errors.wrong_type', $limits),
            'file.uploaded' => __('admin.media.errors.upload_failed', $limits),
        ];
    }

    public function mediaType(): MediaType
    {
        return $this->input('type') === MediaType::Video->value ? MediaType::Video : MediaType::Image;
    }
}
