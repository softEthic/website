<?php

use App\Actions\MarkSlackInvited;
use App\Models\AuditLog;
use App\Models\User;

it('records the first Slack invitation once', function () {
    $this->freezeSecond();
    $member = User::factory()->create(['slack_invited_at' => null]);

    expect(app(MarkSlackInvited::class)->handle($member))->toBeTrue();
    $this->travel(1)->day();
    expect(app(MarkSlackInvited::class)->handle($member->fresh()))->toBeFalse();

    expect($member->fresh()->slack_invited_at->equalTo(now()->subDay()))->toBeTrue()
        ->and(AuditLog::query()->where('action', 'member.slack_invited')->count())->toBe(1);
});
