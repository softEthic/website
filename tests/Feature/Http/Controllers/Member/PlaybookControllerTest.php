<?php

use App\Models\User;
use Database\Seeders\CmsSeeder;
use Inertia\Testing\AssertableInertia as Assert;

it('shows members the playbook from the CMS', function () {
    $this->seed(CmsSeeder::class);

    $this->actingAs(User::factory()->create())
        ->get('/member/playbook')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('member/playbook')
            ->where('content.intro.heading', 'How we work'));
});
