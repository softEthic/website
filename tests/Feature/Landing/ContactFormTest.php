<?php

use Inertia\Testing\AssertableInertia as Assert;

test('contact page is displayed', function () {
    $this->get('/contact')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('landing/contact')
        );
});

test('a valid contact message is saved', function () {
    $response = $this->post('/contact', [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'subject' => 'Website question',
        'message' => 'I would like to learn more about your organization.',
    ]);

    $response->assertRedirect(route('contact'));

    $this->assertDatabaseHas('contact_messages', [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'subject' => 'Website question',
        'message' => 'I would like to learn more about your organization.',
        'is_read' => false,
        'archived_at' => null,
    ]);

    $this->assertDatabaseCount('contact_messages', 1);
});

test('contact message validation requires all fields', function () {
    $response = $this->post('/contact', []);

    $response->assertSessionHasErrors([
        'name',
        'email',
        'subject',
        'message',
    ]);

    $this->assertDatabaseCount('contact_messages', 0);
});

test('contact message validation requires a valid email', function () {
    $response = $this->post('/contact', [
        'name' => 'John Doe',
        'email' => 'not-an-email',
        'subject' => 'Website question',
        'message' => 'Hello!',
    ]);

    $response->assertSessionHasErrors('email');

    $this->assertDatabaseCount('contact_messages', 0);
});
