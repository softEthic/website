<?php

use App\Models\ContactMessage;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
});

it('forbids members from the contact inbox and its actions', function () {
    $member = User::factory()->create();

    $message = ContactMessage::query()->create([
        'name' => 'Test Member',
        'email' => 'member@example.com',
        'subject' => 'Test subject',
        'message' => 'This is a test message.',
    ]);

    $this->actingAs($member)
        ->get('/admin/messages')
        ->assertForbidden();

    $this->actingAs($member)
        ->post("/admin/messages/{$message->id}/read")
        ->assertForbidden();

    $this->actingAs($member)
        ->post("/admin/messages/{$message->id}/unread")
        ->assertForbidden();

    $this->actingAs($member)
        ->post("/admin/messages/{$message->id}/archive")
        ->assertForbidden();
});

it('allows admins to view the contact inbox', function () {
    ContactMessage::query()->create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'subject' => 'Website feedback',
        'message' => 'I have some feedback about the website.',
    ]);

    $this->actingAs($this->admin)
        ->get('/admin/messages')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/messages')
            ->has('messages.data', 1)
        );
});

it('filters contact messages by inbox tab', function () {
    ContactMessage::query()->create([
        'name' => 'New Person',
        'email' => 'new@example.com',
        'subject' => 'New message',
        'message' => 'Unread message.',
    ]);

    ContactMessage::query()->create([
        'name' => 'Read Person',
        'email' => 'read@example.com',
        'subject' => 'Read message',
        'message' => 'Already read.',
        'is_read' => true,
    ]);

    ContactMessage::query()->create([
        'name' => 'Archived Person',
        'email' => 'archived@example.com',
        'subject' => 'Archived message',
        'message' => 'Archived message.',
        'archived_at' => now(),
    ]);

    $this->actingAs($this->admin)
        ->get('/admin/messages?tab=new')
        ->assertInertia(fn ($page) => $page
            ->where('tab', 'new')
            ->has('messages.data', 1)
        );

    $this->actingAs($this->admin)
        ->get('/admin/messages?tab=read')
        ->assertInertia(fn ($page) => $page
            ->where('tab', 'read')
            ->has('messages.data', 1)
        );

    $this->actingAs($this->admin)
        ->get('/admin/messages?tab=archived')
        ->assertInertia(fn ($page) => $page
            ->where('tab', 'archived')
            ->has('messages.data', 1)
        );
});

it('allows admins to update contact message status', function () {
    $message = ContactMessage::query()->create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'subject' => 'Test subject',
        'message' => 'Test message.',
    ]);

    $this->actingAs($this->admin)
        ->post("/admin/messages/{$message->id}/read")
        ->assertRedirect();

    expect($message->fresh()->is_read)->toBeTrue();

    $this->post("/admin/messages/{$message->id}/unread")
        ->assertRedirect();

    expect($message->fresh()->is_read)->toBeFalse();

    $this->post("/admin/messages/{$message->id}/archive")
        ->assertRedirect();

    expect($message->fresh()->archived_at)->not->toBeNull();
});
