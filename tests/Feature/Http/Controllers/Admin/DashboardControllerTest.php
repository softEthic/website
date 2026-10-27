<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('forbids members from the dashboard', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
});

it('loads the KPI cards after the page with real numbers', function () {
    $this->freezeSecond();
    $admin = User::factory()->admin()->create(['created_at' => now()->subYear(), 'last_active_at' => now()]);
    User::factory()->create(['created_at' => now()->subDays(40), 'last_active_at' => now()->subDays(29)]);
    User::factory()->create(['created_at' => now()->subDays(5), 'last_active_at' => now()->subDays(31)]);
    User::factory()->suspended()->create(['created_at' => now()->subYear(), 'last_active_at' => now()]);
    User::factory()->pending()->create(['created_at' => now()->subDays(6)]);
    User::factory()->pending()->create(['created_at' => now()->subDays(2)]);
    User::factory()->rejected()->create(['created_at' => now()->subDays(3)]);

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/dashboard')
            ->missing('stats')
            ->loadDeferredProps(fn (Assert $reload) => $reload->where('stats', [
                'members' => ['total' => 6, 'active' => 3, 'newThisMonth' => 3],
                'pendingVerifications' => ['total' => 2, 'oldestWaitingDays' => 6],
                'monthlyActiveUsers' => ['total' => 2, 'activeMembers' => 3],
            ])));
});

it('reports nobody waiting when there are no pending verifications', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin')
        ->assertInertia(fn (Assert $page) => $page
            ->loadDeferredProps(fn (Assert $reload) => $reload
                ->where('stats.pendingVerifications', ['total' => 0, 'oldestWaitingDays' => null])));
});
