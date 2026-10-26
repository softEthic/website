<?php

namespace App\Http\Controllers\Admin;

use App\Cms\Editor\ContentEditor;
use App\Cms\Editor\PublishCheck;
use App\Enums\CmsDocumentKind;
use App\Http\Controllers\Controller;
use App\Models\CmsDocument;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

/**
 * Preview, publish and discard a document's draft (ADM-CMS-03).
 */
class ContentPublishController extends Controller
{
    /**
     * How long a preview link works. Anyone with the link can open it until then.
     */
    private const int PREVIEW_MINUTES = 60;

    /**
     * Open the public page with the draft through a temporary signed link.
     * Globals are previewed on the home page.
     */
    public function preview(CmsDocument $cmsDocument): RedirectResponse
    {
        $document = $cmsDocument->schema();
        $route = $document->kind === CmsDocumentKind::Page ? $document->route : 'home';

        abort_if($route === null, 404);

        return redirect()->away(URL::temporarySignedRoute(
            $route,
            now()->addMinutes(self::PREVIEW_MINUTES),
            ['cms_preview' => $document->key],
        ));
    }

    public function publish(Request $request, CmsDocument $cmsDocument): RedirectResponse
    {
        if (PublishCheck::problems($cmsDocument->schema(), $cmsDocument->draft) !== []) {
            throw ValidationException::withMessages(['publish' => __('admin.content.errors.fix_before_publishing')]);
        }

        $before = $cmsDocument->published;
        $cmsDocument->publish($this->admin($request));

        Audit::record('cms.published', $cmsDocument, ['before' => $before, 'after' => $cmsDocument->published]);

        return Inertia::flash('status', __('admin.content.flash.published'))->back();
    }

    /**
     * Go back to the published content. Opens the document root, since the
     * current screen may not exist anymore (e.g. a list item added in the draft).
     */
    public function discard(Request $request, CmsDocument $cmsDocument): RedirectResponse
    {
        if (! $cmsDocument->exists || ! $cmsDocument->hasUnpublishedChanges()) {
            return to_route('admin.content.show', ['cmsDocument' => $cmsDocument]);
        }

        $discarded = $cmsDocument->draft;
        app(ContentEditor::class)->discard($cmsDocument, $this->admin($request));

        Audit::record('cms.discarded', $cmsDocument, ['discarded' => $discarded]);

        Inertia::flash('status', __('admin.content.flash.discarded'));

        return to_route('admin.content.show', ['cmsDocument' => $cmsDocument]);
    }

    private function admin(Request $request): ?User
    {
        $user = $request->user();

        return $user instanceof User ? $user : null;
    }
}
