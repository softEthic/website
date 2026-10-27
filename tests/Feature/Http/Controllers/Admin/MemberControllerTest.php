<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create(['first_name' => 'Org', 'last_name' => 'Anizer']);
});

it('forbids members from the members table', function () {
    $this->actingAs(User::factory()->create())->get('/admin/members')->assertForbidden();
});

it('lists members with their status and counts per quick filter', function () {
    User::factory()->pending()->create(['first_name' => 'Pat', 'last_name' => 'Pending']);
    User::factory()->suspended()->create();
    User::factory()->create();

    $this->actingAs($this->admin)
        ->get('/admin/members')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/members/index')
            ->has('members.data', 4)
            ->where('members.meta.total', 4)
            ->where('table.sort', 'created_at')
            ->where('statusCounts', ['all' => 4, 'pending' => 1, 'active' => 2, 'suspended' => 1]));
});

it('filters by status, searches and sorts from the URL', function () {
    User::factory()->pending()->create(['first_name' => 'Pat', 'last_name' => 'Pending']);
    User::factory()->pending()->create(['first_name' => 'Ana', 'last_name' => 'Waiting']);

    $this->actingAs($this->admin)
        ->get('/admin/members?status=pending&sort=name&direction=asc')
        ->assertInertia(fn (Assert $page) => $page
            ->where('table.filters', ['status' => 'pending'])
            ->where('members.data.0.name', 'Ana Waiting')
            ->where('members.data.1.name', 'Pat Pending'));

    $this->actingAs($this->admin)
        ->get('/admin/members?search=waiting')
        ->assertInertia(fn (Assert $page) => $page->has('members.data', 1)->where('members.data.0.name', 'Ana Waiting'));
});

it('never sends phone numbers or addresses to the table', function () {
    $this->actingAs($this->admin)
        ->get('/admin/members')
        ->assertInertia(fn (Assert $page) => $page->where(
            'members.data.0',
            fn ($member) => array_keys(collect($member)->all()) === ['id', 'name', 'email', 'role', 'accountStatus', 'verificationStatus', 'joinedAt', 'lastActiveAt'],
        ));
});
