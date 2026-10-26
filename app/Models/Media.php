<?php

namespace App\Models;

use App\Casts\AsTranslation;
use App\Cms\MediaUsage;
use App\Enums\MediaType;
use App\Support\Translation;
use Database\Factories\MediaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * One item of the media library (DATA-CMS-03): an uploaded image or video, or
 * a YouTube/Vimeo embed. CMS image and video fields store its {@see url()}
 * as their `src`, so content keeps the same shape whatever picked it.
 *
 * @property int $id
 * @property MediaType $type
 * @property string $name
 * @property string|null $disk
 * @property string|null $path
 * @property string|null $url
 * @property string|null $mime
 * @property int|null $size
 * @property int|null $width
 * @property int|null $height
 * @property int|null $duration
 * @property Translation|null $alt
 * @property int|null $uploaded_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['type', 'name', 'disk', 'path', 'url', 'mime', 'size', 'width', 'height', 'duration', 'alt', 'uploaded_by'])]
class Media extends Model
{
    /** @use HasFactory<MediaFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => MediaType::class,
            'alt' => AsTranslation::class,
        ];
    }

    /**
     * Media that is still used somewhere can't be deleted.
     */
    protected static function booted(): void
    {
        static::deleting(fn (Media $media): bool => ! $media->isInUse());

        static::deleted(function (Media $media): void {
            if ($media->disk !== null && $media->path !== null) {
                Storage::disk($media->disk)->delete($media->path);
            }
        });
    }

    /**
     * Public URL: the stored file's URL, or the embed URL.
     */
    public function url(): string
    {
        if ($this->disk !== null && $this->path !== null) {
            return Storage::disk($this->disk)->url($this->path);
        }

        return (string) $this->url;
    }

    /**
     * Whether a CMS document (draft or published) points to this media in an
     * image or video field. Event banners and project covers join this check
     * when they exist.
     */
    public function isInUse(): bool
    {
        return app(MediaUsage::class)->isUsed($this);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
