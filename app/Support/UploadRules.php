<?php

namespace App\Support;

use App\Enums\MediaType;
use Illuminate\Validation\Rules\File;

/**
 * Upload limits shared by every form that accepts files (PLT-APP-09, brief
 * §2.3.3), so avatars, covers, banners and the CMS all use the same rules:
 *
 *     'image' => ['required', UploadRules::image()],
 */
class UploadRules
{
    public const int IMAGE_MAX_MB = 5;

    public const int VIDEO_MAX_MB = 20;

    /**
     * @var list<string>
     */
    public const array IMAGE_TYPES = ['jpg', 'png', 'webp'];

    /**
     * @var list<string>
     */
    public const array VIDEO_TYPES = ['mp4'];

    public static function image(): File
    {
        return File::image()->types(self::IMAGE_TYPES)->max(self::IMAGE_MAX_MB.'mb');
    }

    public static function video(): File
    {
        return File::types(self::VIDEO_TYPES)->max(self::VIDEO_MAX_MB.'mb');
    }

    /**
     * The same limits for the browser, so it can refuse a file before uploading it.
     *
     * @return array{image: array{types: list<string>, maxMb: int}, video: array{types: list<string>, maxMb: int}}
     */
    public static function limits(): array
    {
        return [
            'image' => ['types' => self::IMAGE_TYPES, 'maxMb' => self::IMAGE_MAX_MB],
            'video' => ['types' => self::VIDEO_TYPES, 'maxMb' => self::VIDEO_MAX_MB],
        ];
    }

    /**
     * The rule for an uploaded file of a media type (embeds aren't uploads).
     */
    public static function for(MediaType $type): File
    {
        return $type === MediaType::Video ? self::video() : self::image();
    }
}
