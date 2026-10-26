<?php

use App\Models\CmsDocument;
use App\Models\User;

it('publishes the draft and records who published it', function () {
    $admin = User::factory()->admin()->create();
    $document = CmsDocument::factory()->create(['draft' => ['slug' => 'home']]);

    $document->publish($admin);

    expect($document->fresh())
        ->published->toBe(['slug' => 'home'])
        ->published_by->toBe($admin->id)
        ->published_at->not->toBeNull();
});

it('reports unpublished changes until the draft is published', function () {
    $document = CmsDocument::factory()->published(['slug' => 'home'])->create();
    $document->update(['draft' => ['slug' => 'changed']]);

    $before = $document->hasUnpublishedChanges();
    $document->publish();

    expect($before)->toBeTrue()
        ->and($document->hasUnpublishedChanges())->toBeFalse();
});
