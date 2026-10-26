<?php

namespace App\Cms;

use App\Cms\Editor\CmsLabels;
use App\Cms\Editor\CmsPath;
use App\Models\CmsDocument;
use App\Models\Media;

/**
 * Where media is used in CMS content (drafts and published versions): every
 * `src` and `poster` of an image or video field. Content is scanned once per
 * request, so checking many media items costs one query.
 */
class MediaUsage
{
    /**
     * @var list<array{document: CmsDocument, key: string, src: string, published: bool}>|null
     */
    private ?array $references = null;

    public function isUsed(Media $media): bool
    {
        return $this->referencesTo($media) !== [];
    }

    /**
     * Each place the media is used, labelled for admins and linked to the editor.
     *
     * @return list<array{document: string, label: string, path: string, published: bool}>
     */
    public function places(Media $media): array
    {
        $places = [];

        foreach ($this->referencesTo($media) as $reference) {
            $document = $reference['document'];
            $schema = app(CmsSchema::class)->find($document->key);
            $content = $reference['published'] ? ($document->published ?? []) : $document->draft;
            $path = $schema === null ? '' : CmsPath::forContentKey($schema, $content, $reference['key']);
            $node = $schema === null ? null : CmsPath::resolve($schema, $document->draft, $path);

            $place = [
                'document' => $document->key,
                'label' => implode(' › ', array_column($node->breadcrumbs ?? [['label' => CmsLabels::document($document->key)]], 'label')),
                'path' => $node === null ? '' : $path,
                'published' => $reference['published'],
            ];

            $places[$place['document'].'|'.$place['path']] ??= $place;
        }

        return array_values($places);
    }

    /**
     * Forget the scanned content (after content changes in the same request).
     */
    public function flush(): void
    {
        $this->references = null;
    }

    /**
     * @return list<array{document: CmsDocument, key: string, src: string, published: bool}>
     */
    private function referencesTo(Media $media): array
    {
        return array_values(array_filter(
            $this->references(),
            fn (array $reference): bool => $media->path !== null
                ? str_ends_with($reference['src'], '/'.$media->path)
                : $reference['src'] === $media->url,
        ));
    }

    /**
     * @return list<array{document: CmsDocument, key: string, src: string, published: bool}>
     */
    private function references(): array
    {
        if ($this->references !== null) {
            return $this->references;
        }

        $references = [];

        foreach (CmsDocument::query()->get() as $document) {
            $this->collect($document, $document->draft, '', false, $references);
            $this->collect($document, $document->published ?? [], '', true, $references);
        }

        return $this->references = $references;
    }

    /**
     * @param  array<array-key, mixed>  $content
     * @param  list<array{document: CmsDocument, key: string, src: string, published: bool}>  $references
     */
    private function collect(CmsDocument $document, array $content, string $prefix, bool $published, array &$references): void
    {
        foreach ($content as $key => $value) {
            $path = ltrim("{$prefix}.{$key}", '.');

            if (is_array($value)) {
                $this->collect($document, $value, $path, $published, $references);
            } elseif (in_array($key, ['src', 'poster'], true) && is_string($value) && $value !== '') {
                $references[] = ['document' => $document, 'key' => $path, 'src' => $value, 'published' => $published];
            }
        }
    }
}
