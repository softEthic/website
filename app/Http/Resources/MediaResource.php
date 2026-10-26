<?php

namespace App\Http\Resources;

use App\Cms\MediaUsage;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Media
 */
class MediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type->value,
            'name' => $this->name,
            'url' => $this->url(),
            'mime' => $this->mime,
            'size' => $this->size,
            'width' => $this->width,
            'height' => $this->height,
            'alt' => (object) ($this->alt?->all() ?? []),
            'createdAt' => $this->created_at?->toIso8601String(),
            'usages' => $this->when(
                $request->routeIs('admin.content.index'),
                fn (): array => app(MediaUsage::class)->places($this->resource),
            ),
        ];
    }
}
