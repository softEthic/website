<?php

namespace App\Enums;

/**
 * Kinds of item in the media library (DATA-CMS-03).
 */
enum MediaType: string
{
    /** An uploaded jpg, png or webp image. */
    case Image = 'image';

    /** An uploaded mp4 video. */
    case Video = 'video';

    /** A YouTube or Vimeo video, stored as its embed URL. */
    case Embed = 'embed';
}
