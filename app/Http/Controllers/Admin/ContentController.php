<?php

namespace App\Http\Controllers\Admin;

use App\Cms\CmsSchema;
use App\Cms\Editor\CmsLabels;
use App\Cms\Editor\CmsNode;
use App\Cms\Editor\CmsPath;
use App\Cms\Editor\ContentEditor;
use App\Cms\Editor\EditorScreen;
use App\Cms\Schema\Document;
use App\Enums\MediaType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateContentRequest;
use App\Http\Requests\Admin\UpdateSectionsRequest;
use App\Http\Resources\MediaResource;
use App\Models\CmsDocument;
use App\Models\Media;
use App\Models\User;
use App\Support\UploadRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The website content editor (ADM-CMS-01, ADM-CMS-02). Every URL segment
 * after the document key walks one level down its schema (see CmsPath).
 */
class ContentController extends Controller
{
    /**
     * Cookie that remembers the editor layout: `tree` (with the outline) or `focused`.
     */
    public const string LAYOUT_COOKIE = 'cms_editor_layout';

    public function __construct(private readonly ContentEditor $editor) {}

    /**
     * Media items per infinite-scroll page on the Media tab.
     */
    private const int MEDIA_PER_PAGE = 24;

    /**
     * Two tabs: every page and global with what is published and what is
     * waiting (ADM-CMS-01), and the media library (ADM-MEDIA-01, `?section=media`,
     * filtered with `?type=image|video|embed`).
     */
    public function index(Request $request, CmsSchema $schema): Response
    {
        $section = $request->query('section') === 'media' ? 'media' : 'pages';
        $type = MediaType::tryFrom((string) $request->query('type'));
        $models = CmsDocument::query()->with('publisher:id,name')->get()->keyBy('key');

        return Inertia::render('admin/content/index', [
            'section' => $section,
            'mediaType' => $type?->value,
            'media' => $section === 'media'
                ? Inertia::scroll(fn () => MediaResource::collection(
                    Media::query()
                        ->when($type, fn ($query, MediaType $type) => $query->where('type', $type))
                        ->orderByDesc('id')
                        ->cursorPaginate(self::MEDIA_PER_PAGE)
                        ->withQueryString(),
                ))
                : null,
            'uploadLimits' => UploadRules::limits(),
            'documents' => array_values(array_map(function (Document $document) use ($models): array {
                $model = $models->get($document->key);

                return [
                    'key' => $document->key,
                    'label' => CmsLabels::document($document->key),
                    'kind' => $document->kind->value,
                    'publishedAt' => $model?->published_at?->toIso8601String(),
                    'publishedBy' => $model?->publisher?->name,
                    'hasDraftChanges' => $model?->hasUnpublishedChanges() ?? false,
                ];
            }, $schema->documents())),
        ]);
    }

    public function show(Request $request, CmsDocument $cmsDocument, string $path = ''): Response
    {
        return Inertia::render('admin/content/edit', [
            ...EditorScreen::for($cmsDocument, $this->node($cmsDocument, $path)),
            'layout' => $request->cookie(self::LAYOUT_COOKIE) === 'focused' ? 'focused' : 'tree',
            'uploadLimits' => UploadRules::limits(),
        ]);
    }

    /**
     * Save a form, or a list's order and hidden items, into the draft.
     */
    public function update(UpdateContentRequest $request, CmsDocument $cmsDocument): RedirectResponse
    {
        $node = $request->node();

        if ($node->isList()) {
            /** @var list<array{key: string, hidden: bool|string|int}> $items */
            $items = $request->validated('items');

            $this->editor->saveItems($cmsDocument, $node, array_map(fn (array $item): array => [
                'key' => $item['key'],
                'hidden' => filter_var($item['hidden'], FILTER_VALIDATE_BOOLEAN),
            ], $items), $this->admin($request));
        } else {
            $this->editor->saveFields($cmsDocument, $node, $request->validated(), $this->admin($request));
        }

        return Inertia::flash('status', __('admin.content.flash.saved'))->back();
    }

    /**
     * Add an item to a list and open it.
     */
    public function store(Request $request, CmsDocument $cmsDocument, string $path): RedirectResponse
    {
        $node = $this->node($cmsDocument, $path);

        abort_unless($node->isList(), 404);

        $max = $node->field?->max;

        if ($max !== null && count($this->editor->items($cmsDocument->draft, $node)) >= $max) {
            throw ValidationException::withMessages(['items' => __('admin.content.errors.max_items', ['max' => $max])]);
        }

        $key = $this->editor->addItem($cmsDocument, $node, $this->admin($request));

        return to_route('admin.content.show', ['cmsDocument' => $cmsDocument, 'path' => "{$node->path()}/{$key}"]);
    }

    /**
     * Remove a list item and go back to its list.
     */
    public function destroy(Request $request, CmsDocument $cmsDocument, string $path): RedirectResponse
    {
        $node = $this->node($cmsDocument, $path);

        abort_unless($node->isListItem, 404);

        $list = CmsPath::resolve($node->document, $cmsDocument->draft, implode('/', array_slice($node->segments, 0, -1)));
        $min = $node->field?->min;

        if ($list !== null && $min !== null && count($this->editor->items($cmsDocument->draft, $list)) <= $min) {
            throw ValidationException::withMessages(['items' => __('admin.content.errors.min_items', ['min' => $min])]);
        }

        $this->editor->removeItem($cmsDocument, $node, $this->admin($request));

        return to_route('admin.content.show', ['cmsDocument' => $cmsDocument, 'path' => $list?->path()]);
    }

    /**
     * Reorder and show/hide a page's sections.
     */
    public function sections(UpdateSectionsRequest $request, CmsDocument $cmsDocument): RedirectResponse
    {
        $this->editor->saveSections($cmsDocument, $request->sections(), $this->admin($request));

        return back();
    }

    private function node(CmsDocument $cmsDocument, string $path): CmsNode
    {
        return CmsPath::resolve($cmsDocument->schema(), $cmsDocument->draft, $path) ?? abort(404);
    }

    private function admin(Request $request): ?User
    {
        $user = $request->user();

        return $user instanceof User ? $user : null;
    }
}
