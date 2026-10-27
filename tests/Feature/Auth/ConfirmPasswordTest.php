<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('asks signed-in members to confirm their password', function () {
    $this->actingAs(User::factory()->create())
        ->get('/user/confirm-password')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/confirm-password'));
});

it('confirms the password and remembers it for sensitive actions', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/user/confirm-password', ['password' => 'password'])
        ->assertRedirect()
        ->assertSessionHas('auth.password_confirmed_at');
});

it('refuses a wrong password', function () {
    $this->actingAs(User::factory()->create())
        ->post('/user/confirm-password', ['password' => 'wrong-password'])
        ->assertSessionHasErrors('password')
        ->assertSessionMissing('auth.password_confirmed_at');
});
