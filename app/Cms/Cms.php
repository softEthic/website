<?php

namespace App\Cms;

use App\Enums\CmsDocumentKind;
use App\Models\CmsDocument;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use InvalidArgumentException;

/**
 * Reads published CMS content for pages and globals, in the visitor's language.
 *
 *     $cms->page('home');    // ['sections' => ['hero', …], 'hero' => [...], …]
 *     $cms->global('site');
 */
class Cms
{
    private const string VERSION_KEY = 'cms.version';

    public function __construct(
        private readonly CmsSchema $schema,
        private readonly ContentResolver $resolver,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function page(string $key): array
    {
        return $this->content($key, CmsDocumentKind::Page);
    }

    /**
     * @return array<string, mixed>
     */
    public function global(string $key): array
    {
        return $this->content($key, CmsDocumentKind::Global);
    }

    /**
     * Changes every time something is published, so caches and clients can refresh.
     */
    public function version(): int
    {
        $version = Cache::get(self::VERSION_KEY, 1);

        return is_int($version) ? $version : 1;
    }

    /**
     * Forget cached content after a publish.
     */
    public function flush(): void
    {
        Cache::forever(self::VERSION_KEY, $this->version() + 1);
    }

    /**
     * @return array<string, mixed>
     */
    private function content(string $key, CmsDocumentKind $kind): array
    {
        $document = $this->schema->get($key);

        if ($document->kind !== $kind) {
            throw new InvalidArgumentException("The CMS document [{$key}] is a {$document->kind->value}, not a {$kind->value}.");
        }

        $locale = App::currentLocale();

        /** @var array<string, mixed> */
        return Cache::rememberForever(
            "cms.content.{$key}.{$locale}.v{$this->version()}",
            fn (): array => $this->resolver->resolve(
                $document,
                CmsDocument::query()->where('key', $key)->first()->published ?? [],
                $locale,
            ),
        );
    }
}
