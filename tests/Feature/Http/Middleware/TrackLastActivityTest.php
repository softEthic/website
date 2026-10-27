<?php

use App\Models\User;

beforeEach(function () {
    $this->freezeSecond();
});

it('records activity on the first request', function () {
    $user = User::factory()->create(['last_active_at' => null]);

    $this->actingAs($user)->get('/member/playbook');

    expect($user->fresh()->last_active_at->equalTo(now()))->toBeTrue();
});

it('writes at most once every 15 minutes without touching updated_at', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->get('/member/playbook');
    $firstSeen = $user->fresh()->last_active_at;
    $updatedAt = $user->fresh()->updated_at;

    $this->travel(14)->minutes();
    $this->actingAs($user->fresh())->get('/member/playbook');

    expect($user->fresh()->last_active_at->equalTo($firstSeen))->toBeTrue();

    $this->travel(1)->minutes();
    $this->actingAs($user->fresh())->get('/member/playbook');

    expect($user->fresh()->last_active_at->equalTo(now()))->toBeTrue()
        ->and($user->fresh()->updated_at->equalTo($updatedAt))->toBeTrue();
});

it('does nothing for guests', function () {
    $this->get('/')->assertOk();

    expect(User::query()->whereNotNull('last_active_at')->count())->toBe(0);
});
