<?php

use App\Models\CmsDocument;
use App\Models\User;
use App\Support\Audit;

it('records the signed-in admin, the subject, the changes and the IP address', function () {
    $admin = User::factory()->admin()->create();
    $document = CmsDocument::factory()->create();
    $this->actingAs($admin);

    $entry = Audit::record('cms.published', $document, ['before' => null, 'after' => ['title' => 'Hi']]);

    expect($entry->fresh())
        ->user_id->toBe($admin->id)
        ->action->toBe('cms.published')
        ->subject_type->toBe($document->getMorphClass())
        ->subject_id->toBe($document->id)
        ->changes->toBe(['before' => null, 'after' => ['title' => 'Hi']])
        ->ip_address->toBe('127.0.0.1');
});

it('records actions without a subject or a signed-in user', function () {
    $entry = Audit::record('system.checked');

    expect($entry->fresh())
        ->user_id->toBeNull()
        ->subject_type->toBeNull()
        ->changes->toBeNull();
});
