<?php

namespace App\Models;

use App\Cms\Cms;
use App\Cms\CmsSchema;
use App\Cms\Schema\Document;
use App\Enums\CmsDocumentKind;
use Database\Factories\CmsDocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One CMS page or global. Editors change `draft`; visitors see `published`.
 *
 * @property int $id
 * @property string $key
 * @property CmsDocumentKind $kind
 * @property array<string, mixed> $draft
 * @property array<string, mixed>|null $published
 * @property Carbon|null $published_at
 * @property int|null $published_by
 * @property int|null $updated_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['key', 'kind', 'draft', 'updated_by'])]
class CmsDocument extends Model
{
    /** @use HasFactory<CmsDocumentFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kind' => CmsDocumentKind::class,
            'draft' => 'array',
            'published' => 'array',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Editor URLs use the document key, e.g. `/admin/content/home`.
     */
    public function getRouteKeyName(): string
    {
        return 'key';
    }

    /**
     * The document's schema from config/cms.php.
     */
    public function schema(): Document
    {
        return app(CmsSchema::class)->get($this->key);
    }

    /**
     * Make the current draft visible to visitors.
     */
    public function publish(?User $by = null): void
    {
        $this->forceFill([
            'published' => $this->draft,
            'published_at' => now(),
            'published_by' => $by?->id,
        ])->save();

        app(Cms::class)->flush();
    }

    /**
     * Whether the draft differs from what visitors currently see.
     */
    public function hasUnpublishedChanges(): bool
    {
        return $this->draft !== $this->published;
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
