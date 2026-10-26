<?php

namespace App\Actions;

use App\Enums\MediaType;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;

/**
 * Stores a validated image or video upload on the media disk and adds it to
 * the media library (DATA-CMS-03). Validate with UploadRules first.
 */
class UploadMedia
{
    public function handle(UploadedFile $file, MediaType $type, ?User $by = null): Media
    {
        if ($type === MediaType::Embed) {
            throw new InvalidArgumentException('Embeds are not uploads; use AddVideoEmbed.');
        }

        $disk = (string) config('filesystems.media_disk', 'public');
        $path = $file->store('media', $disk);

        if ($path === false) {
            throw new InvalidArgumentException("The file could not be stored on the [{$disk}] disk.");
        }

        $dimensions = $type === MediaType::Image ? @getimagesize($file->getRealPath()) : false;

        return Media::query()->create([
            'type' => $type,
            'name' => $file->getClientOriginalName(),
            'disk' => $disk,
            'path' => $path,
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
            'width' => $dimensions === false ? null : $dimensions[0],
            'height' => $dimensions === false ? null : $dimensions[1],
            'uploaded_by' => $by?->id,
        ]);
    }
}
