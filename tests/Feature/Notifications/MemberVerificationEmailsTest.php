<?php

use App\Models\CmsDocument;
use App\Models\User;
use App\Notifications\MemberApproved;
use App\Notifications\MemberRejected;
use Database\Seeders\CmsSeeder;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\App;

beforeEach(fn () => $this->seed(CmsSeeder::class));

function publishSite(array $changes): void
{
    $site = CmsDocument::query()->where('key', 'site')->sole();
    $site->update(['draft' => $changes + $site->draft]);
    $site->publish();
}

it('welcomes verified members with a sign-in link and the Slack invite', function () {
    publishSite(['slackInviteUrl' => 'https://join.slack.com/t/ctm/shared_invite/abc']);
    $member = User::factory()->create(['first_name' => 'Amélie']);

    $html = (string) (new MemberApproved)->toMail($member)->render();

    expect($html)->toContain('Welcome, Amélie!')
        ->toContain(route('login'))
        ->toContain('https://join.slack.com/t/ctm/shared_invite/abc')
        ->and(new MemberApproved)->toBeInstanceOf(ShouldQueue::class);
});

it('leaves the Slack line out until an invite link is set', function () {
    $html = (string) (new MemberApproved)->toMail(User::factory()->create())->render();

    expect($html)->not->toContain('Slack');
});

it('tells rejected members the reason and who to contact, in their language', function () {
    App::setLocale('fr');
    publishSite(['contactEmail' => 'bonjour@civictechmoncton.ca']);
    $member = User::factory()->create(['locale' => 'fr']);

    $html = (string) (new MemberRejected('Nom différent sur la pièce.'))->toMail($member)->render();

    expect($html)->toContain('Raison : Nom différent sur la pièce.')
        ->toContain('bonjour@civictechmoncton.ca');
});
