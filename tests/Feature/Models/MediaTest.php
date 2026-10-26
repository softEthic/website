<?php

use App\Models\CmsDocument;
use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

it('refuses to delete media used by a CMS draft or published content', function (string $column) {
    $media = Media::factory()->create(['path' => UploadedFile::fake()->image('logo.png')->store('media', 'public')]);
    CmsDocument::factory()->create([
        $column => ['partners' => ['partners' => [['_key' => 'a', 'logo' => ['src' => $media->url(), 'alt' => null]]]]],
    ]);

    expect($media->isInUse())->toBeTrue()
        ->and($media->delete())->toBeFalse()
        ->and($media->fresh())->not->toBeNull();

    Storage::disk('public')->assertExists($media->path);
})->with(['draft', 'published']);

it('finds uploads by path even when the site URL changed', function () {
    $media = Media::factory()->create();
    CmsDocument::factory()->create(['draft' => ['hero' => ['video' => ['src' => 'https://old.example.org/storage/x', 'poster' => "https://old.example.org/storage/{$media->path}"]]]]);

    expect($media->isInUse())->toBeTrue();
});

it('deletes unused media and its file', function () {
    $media = Media::factory()->create(['path' => UploadedFile::fake()->image('old.png')->store('media', 'public')]);
    CmsDocument::factory()->create(['draft' => ['hero' => ['image' => ['src' => 'https://example.org/other.png']]]]);

    expect($media->delete())->toBeTrue();

    Storage::disk('public')->assertMissing($media->path);
});

it('matches embeds on their URL', function () {
    $embed = Media::factory()->embed()->create();
    CmsDocument::factory()->create(['draft' => ['hero' => ['video' => ['src' => $embed->url, 'poster' => null]]]]);

    expect($embed->isInUse())->toBeTrue();
});
