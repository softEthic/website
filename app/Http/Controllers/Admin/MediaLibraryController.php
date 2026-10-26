<?php

namespace App\Http\Controllers\Admin;

use App\Actions\AddVideoEmbed;
use App\Actions\UploadMedia;
use App\Cms\MediaUsage;
use App\Enums\MediaType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreVideoEmbedRequest;
use App\Http\Requests\Admin\UpdateMediaRequest;
use App\Http\Requests\Admin\UploadMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

/**
 * The media library. JSON endpoints behind the CMS image and video inputs
 * (ADM-CMS-04): browse, upload a file, add a YouTube/Vimeo link. Page actions
 * for the Media tab of /admin/content (ADM-MEDIA-01): alt text and delete.
 */
class MediaLibraryController extends Controller
{
    private const int PER_PAGE = 24;

    /**
     * Newest first; `kind=image` lists images, `kind=video` lists videos and embeds.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate(['kind' => ['required', Rule::in(['image', 'video'])]]);

        $types = $validated['kind'] === 'video' ? [MediaType::Video, MediaType::Embed] : [MediaType::Image];

        return MediaResource::collection(
            Media::query()->whereIn('type', $types)->orderByDesc('id')->cursorPaginate(self::PER_PAGE)->withQueryString(),
        );
    }

    public function store(UploadMediaRequest $request, UploadMedia $upload): JsonResponse
    {
        $media = $upload->handle($request->file('file'), $request->mediaType(), $this->admin($request));

        return MediaResource::make($media)->response()->setStatusCode(201);
    }

    public function embed(StoreVideoEmbedRequest $request, AddVideoEmbed $addEmbed): JsonResponse
    {
        $media = $addEmbed->handle($request->string('url')->toString(), $this->admin($request));

        return MediaResource::make($media)->response()->setStatusCode($media->wasRecentlyCreated ? 201 : 200);
    }

    /**
     * Save an item's alt text (used when a CMS image field has none of its own).
     */
    public function update(UpdateMediaRequest $request, Media $media): RedirectResponse
    {
        /** @var array<string, string|null>|null $alt */
        $alt = $request->validated('alt');
        $media->update(['alt' => $alt]);

        return Inertia::flash('status', __('admin.media.flash.saved'))->back();
    }

    /**
     * Delete an unused item and its file. Media still used in website content
     * (draft or published) is refused, naming where it's used.
     */
    public function destroy(Media $media, MediaUsage $usage): RedirectResponse
    {
        $usage->flush();
        $places = $usage->places($media);

        if ($places !== []) {
            throw ValidationException::withMessages([
                'media' => __('admin.media.errors.in_use', ['places' => implode(', ', array_column($places, 'label'))]),
            ]);
        }

        $media->delete();

        return Inertia::flash('status', __('admin.media.flash.deleted'))->back();
    }

    private function admin(Request $request): ?User
    {
        $user = $request->user();

        return $user instanceof User ? $user : null;
    }
}
