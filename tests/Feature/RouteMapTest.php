<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

dataset('landing pages', [
    'home' => ['/', 'landing/home'],
    'about' => ['/about', 'landing/about'],
    'projects' => ['/projects', 'landing/projects/index'],
    'project' => ['/projects/open-data-dashboard', 'landing/projects/show'],
    'events' => ['/events', 'landing/events/index'],
    'event' => ['/events/tuesday-meetup', 'landing/events/show'],
    'volunteer' => ['/volunteer', 'landing/volunteer'],
    'contact' => ['/contact', 'landing/contact'],
    'code of conduct' => ['/code-of-conduct', 'landing/legal'],
    'privacy' => ['/privacy', 'landing/legal'],
    'intellectual property' => ['/intellectual-property', 'landing/legal'],
    'nda' => ['/nda', 'landing/legal'],
    'membership terms' => ['/membership-terms', 'landing/legal'],
]);

dataset('guest auth pages', [
    'register' => ['/register', 'auth/register'],
    'login' => ['/login', 'auth/login'],
    'forgot password' => ['/forgot-password', 'auth/forgot-password'],
    'reset password' => ['/reset-password/some-token', 'auth/reset-password'],
    'pending account' => ['/account/pending', 'auth/pending'],
]);

dataset('member pages', [
    'dashboard' => ['/member', 'member/dashboard'],
    'check-in' => ['/member/check-in/1', 'member/check-in'],
    'hours' => ['/member/hours', 'member/hours'],
    'profile' => ['/member/profile', 'member/profile'],
    'skills' => ['/member/skills', 'member/skills'],
    'projects' => ['/member/projects', 'member/projects'],
    'explore' => ['/member/explore', 'member/explore'],
    'roster' => ['/member/roster', 'member/roster'],
    'playbook' => ['/member/playbook', 'member/playbook'],
    'settings' => ['/member/settings', 'member/settings'],
]);

dataset('admin pages', [
    'dashboard' => ['/admin', 'admin/dashboard'],
    'members' => ['/admin/members', 'admin/members'],
    'verifications' => ['/admin/verifications', 'admin/verifications'],
    'attendance' => ['/admin/attendance', 'admin/attendance'],
    'hours' => ['/admin/hours', 'admin/hours'],
    'events' => ['/admin/events', 'admin/events'],
    'projects' => ['/admin/projects', 'admin/projects'],
    'content' => ['/admin/content', 'admin/content'],
    'media' => ['/admin/media', 'admin/media'],
    'skills' => ['/admin/skills', 'admin/skills'],
    'messages' => ['/admin/messages', 'admin/messages'],
    'settings' => ['/admin/settings', 'admin/settings'],
]);

test('landing pages are public', function (string $uri, string $component) {
    $this->get($uri)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component($component));
})->with('landing pages');

test('each legal page shows its own document', function (string $uri, string $document) {
    $this->get($uri)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('landing/legal')
            ->where('page', $document));
})->with([
    'code of conduct' => ['/code-of-conduct', 'code_of_conduct'],
    'privacy' => ['/privacy', 'privacy'],
    'intellectual property' => ['/intellectual-property', 'intellectual_property'],
    'nda' => ['/nda', 'nda'],
    'membership terms' => ['/membership-terms', 'membership_terms'],
]);

test('auth pages are available to guests', function (string $uri, string $component) {
    $this->get($uri)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component($component));
})->with('guest auth pages');

test('signed-in users are redirected away from guest-only auth pages', function () {
    $this->actingAs(User::factory()->create())
        ->get('/login')
        ->assertRedirect();
});

test('guests are sent to the login page from the email verification notice', function () {
    $this->get('/email/verify')->assertRedirect(route('login'));
});

test('signed-in users can open the email verification notice', function () {
    $this->actingAs(User::factory()->unverified()->create())
        ->get('/email/verify')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/verify-email'));
});

test('guests are sent to the login page from the member portal', function (string $uri) {
    $this->get($uri)->assertRedirect(route('login'));
})->with('member pages');

test('members can open the member portal', function (string $uri, string $component) {
    $this->actingAs(User::factory()->create())
        ->get($uri)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component($component));
})->with('member pages');

test('guests are sent to the login page from the admin console', function (string $uri) {
    $this->get($uri)->assertRedirect(route('login'));
})->with('admin pages');

test('members cannot open the admin console', function (string $uri) {
    $this->actingAs(User::factory()->create())
        ->get($uri)
        ->assertForbidden();
})->with('admin pages');

test('admins can open the admin console', function (string $uri, string $component) {
    $this->actingAs(User::factory()->admin()->create())
        ->get($uri)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component($component));
})->with('admin pages');

test('users can sign out', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});

test('the local dev login is not available outside local', function () {
    $this->get('/dev/login/admin')->assertNotFound();
});
