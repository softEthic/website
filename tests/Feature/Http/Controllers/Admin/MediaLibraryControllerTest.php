<?php

use App\Enums\MediaType;
use App\Models\CmsDocument;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->admin = User::factory()->admin()->create();
});

it('forbids members from uploading', function () {
    $this->actingAs(User::factory()->create())
        ->postJson('/admin/media', ['type' => 'image', 'file' => UploadedFile::fake()->image('photo.jpg')])
        ->assertForbidden();
});

describe('store', function () {
    it('uploads an image to the library with its dimensions', function () {
        $response = $this->actingAs($this->admin)
            ->postJson('/admin/media', ['type' => 'image', 'file' => UploadedFile::fake()->image('team.jpg', 1600, 900)])
            ->assertCreated()
            ->assertJsonPath('data.type', 'image')
            ->assertJsonPath('data.name', 'team.jpg')
            ->assertJsonPath('data.width', 1600)
            ->assertJsonPath('data.height', 900);

        $media = Media::query()->sole();

        Storage::disk('public')->assertExists($media->path);
        expect($response->json('data.url'))->toBe(Storage::disk('public')->url($media->path))
            ->and($media->uploaded_by)->toBe($this->admin->id);
    });

    it('uploads an mp4 video', function () {
        $this->actingAs($this->admin)
            ->postJson('/admin/media', ['type' => 'video', 'file' => UploadedFile::fake()->create('demo.mp4', 15 * 1024, 'video/mp4')])
            ->assertCreated()
            ->assertJsonPath('data.type', 'video');

        expect(Media::query()->sole()->type)->toBe(MediaType::Video);
    });

    it('rejects files that break the upload limits with a clear message', function (string $type, UploadedFile $file, string $message) {
        $this->actingAs($this->admin)
            ->postJson('/admin/media', ['type' => $type, 'file' => $file])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['file' => $message]);

        expect(Media::query()->count())->toBe(0);
    })->with([
        'image over 5 MB' => fn () => ['image', UploadedFile::fake()->image('big.jpg')->size(5 * 1024 + 1), 'This file is too big. Use JPG, PNG, WEBP up to 5 MB.'],
        'gif image' => fn () => ['image', UploadedFile::fake()->image('anim.gif'), 'This file type isn’t allowed. Use JPG, PNG, WEBP up to 5 MB.'],
        'video over 20 MB' => fn () => ['video', UploadedFile::fake()->create('long.mp4', 20 * 1024 + 1, 'video/mp4'), 'This file is too big. Use MP4 up to 20 MB.'],
        'mov video' => fn () => ['video', UploadedFile::fake()->create('clip.mov', 100, 'video/quicktime'), 'This file type isn’t allowed. Use MP4 up to 20 MB.'],
    ]);
});

describe('embed', function () {
    it('adds a YouTube link as its embed URL, once', function () {
        $this->actingAs($this->admin)
            ->postJson('/admin/media/embeds', ['url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'])
            ->assertCreated()
            ->assertJsonPath('data.type', 'embed')
            ->assertJsonPath('data.url', 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ');

        $this->actingAs($this->admin)
            ->postJson('/admin/media/embeds', ['url' => 'https://youtu.be/dQw4w9WgXcQ'])
            ->assertOk();

        expect(Media::query()->count())->toBe(1);
    });

    it('rejects links that are not YouTube or Vimeo videos', function () {
        $this->actingAs($this->admin)
            ->postJson('/admin/media/embeds', ['url' => 'https://example.com/video'])
            ->assertJsonValidationErrors(['url' => 'The Video link field must be a YouTube or Vimeo video link.']);
    });
});

describe('index', function () {
    it('lists images or videos, newest first', function () {
        $older = Media::factory()->create();
        $newer = Media::factory()->create();
        $video = Media::factory()->video()->create();
        $embed = Media::factory()->embed()->create();

        $this->actingAs($this->admin)
            ->getJson('/admin/media/library?kind=image')
            ->assertOk()
            ->assertJsonPath('data.*.id', [$newer->id, $older->id]);

        $this->actingAs($this->admin)
            ->getJson('/admin/media/library?kind=video')
            ->assertJsonPath('data.*.id', [$embed->id, $video->id]);
    });

    it('pages through the library with a cursor', function () {
        Media::factory()->count(30)->create();

        $first = $this->actingAs($this->admin)->getJson('/admin/media/library?kind=image')->assertJsonCount(24, 'data');

        $this->actingAs($this->admin)
            ->getJson($first->json('links.next'))
            ->assertJsonCount(6, 'data')
            ->assertJsonPath('links.next', null);
    });
});

describe('update', function () {
    it('saves alt text in each language', function () {
        $media = Media::factory()->create();

        $this->actingAs($this->admin)
            ->patch("/admin/media/{$media->id}", ['alt' => ['en' => 'Volunteers at a meetup', 'fr' => '']])
            ->assertRedirect()
            ->assertInertiaFlash('status', 'Media saved.');

        expect($media->fresh()->alt->all())->toBe(['en' => 'Volunteers at a meetup']);
    });
});

describe('destroy', function () {
    it('deletes unused media and its file', function () {
        $media = Media::factory()->create(['path' => UploadedFile::fake()->image('old.png')->store('media', 'public')]);

        $this->actingAs($this->admin)
            ->delete("/admin/media/{$media->id}")
            ->assertRedirect()
            ->assertInertiaFlash('status', 'Media deleted.');

        expect(Media::query()->count())->toBe(0);
        Storage::disk('public')->assertMissing($media->path);
    });

    it('refuses to delete media used on the website and says where', function () {
        $media = Media::factory()->create();
        CmsDocument::factory()->create([
            'key' => 'home',
            'draft' => ['hero' => ['video' => ['src' => 'https://example.org/v.mp4', 'poster' => $media->url()]]],
        ]);

        $this->actingAs($this->admin)
            ->delete("/admin/media/{$media->id}")
            ->assertSessionHasErrors(['media' => 'This media is still used in: Home › Hero › Video.']);

        expect($media->fresh())->not->toBeNull();
    });
});

it('sends the old media page to the media tab', function () {
    $this->actingAs($this->admin)->get('/admin/media')->assertRedirect('/admin/content?section=media');
});
