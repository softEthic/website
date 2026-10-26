<?php

namespace App\Actions;

use App\Enums\MediaType;
use App\Models\Media;
use App\Models\User;
use App\Rules\VideoEmbedUrl;
use InvalidArgumentException;

/**
 * Adds a YouTube or Vimeo video to the media library as its embed URL. The
 * same video added twice reuses the existing item.
 */
class AddVideoEmbed
{
    public function handle(string $link, ?User $by = null): Media
    {
        $url = VideoEmbedUrl::toEmbedUrl($link)
            ?? throw new InvalidArgumentException("[{$link}] is not a YouTube or Vimeo link.");

        return Media::query()->firstOrCreate(
            ['type' => MediaType::Embed, 'url' => $url],
            [
                'name' => str_contains($url, 'vimeo') ? 'Vimeo video' : 'YouTube video',
                'uploaded_by' => $by?->id,
            ],
        );
    }
}
