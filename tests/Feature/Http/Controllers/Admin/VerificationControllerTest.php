<?php

use App\Enums\AccountStatus;
use App\Enums\VerificationStatus;
use App\Models\AuditLog;
use App\Models\Skill;
use App\Models\User;
use App\Models\UserSkill;
use App\Models\VolunteerApplication;
use App\Notifications\MemberApproved;
use App\Notifications\MemberRejected;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Notification::fake();
    $this->admin = User::factory()->admin()->create();
});

it('forbids members from the queue and its actions', function () {
    $member = User::factory()->create();
    $pending = User::factory()->pending()->create();

    $this->actingAs($member)->get('/admin/verifications')->assertForbidden();
    $this->actingAs($member)->post("/admin/verifications/{$pending->id}/verify")->assertForbidden();
    $this->actingAs($member)->post("/admin/verifications/{$pending->id}/reject", ['reason' => 'x'])->assertForbidden();

    expect($pending->fresh()->verification_status)->toBe(VerificationStatus::PendingVerification);
});

it('lists pending members oldest first with their Join Us answers', function () {
    $newer = User::factory()->pending()->create(['created_at' => now()->subDay()]);
    $older = User::factory()->pending()->create(['created_at' => now()->subWeek(), 'phone' => '506-555-0100']);
    VolunteerApplication::factory()->for($older)->create(['availability_hours_per_week' => 6, 'impact_teams' => ['it']]);
    UserSkill::factory()->for($older)->for(Skill::factory()->state(['name' => ['en' => 'Backend Dev']]))->create();
    User::factory()->create();
    User::factory()->rejected()->create();

    $this->actingAs($this->admin)
        ->get('/admin/verifications')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/verifications/index')
            ->has('members.data', 2)
            ->where('members.data.0.id', $older->id)
            ->where('members.data.0.phone', '506-555-0100')
            ->where('members.data.0.skills', ['Backend Dev'])
            ->where('members.data.0.application.availabilityHoursPerWeek', 6)
            ->where('members.data.0.application.impactTeams', ['it'])
            ->where('members.data.1.id', $newer->id));
});

it('verifies a member so they can sign in, and records who did it', function () {
    $member = User::factory()->pending()->create();

    $this->actingAs($this->admin)
        ->post("/admin/verifications/{$member->id}/verify")
        ->assertRedirect()
        ->assertSessionHas('status', "{$member->name} is verified and can now sign in.");

    $member->refresh();
    expect($member->verification_status)->toBe(VerificationStatus::VerifiedManual)
        ->and($member->account_status)->toBe(AccountStatus::Active)
        ->and($member->verified_by)->toBe($this->admin->id)
        ->and($member->verified_at)->not->toBeNull()
        ->and(AuditLog::query()->sole()->action)->toBe('member.verified');
    Notification::assertSentTo($member, MemberApproved::class);
});

it('verifies only once and never reactivates a suspended member', function () {
    $member = User::factory()->pending()->create();
    $this->actingAs($this->admin)->post("/admin/verifications/{$member->id}/verify");
    $this->actingAs($this->admin)->post("/admin/verifications/{$member->id}/verify")
        ->assertSessionHas('status', "{$member->name} was already verified.");

    $suspended = User::factory()->suspended()->create();
    $this->actingAs($this->admin)->post("/admin/verifications/{$suspended->id}/verify");

    expect(AuditLog::query()->count())->toBe(1)
        ->and($suspended->fresh()->account_status)->toBe(AccountStatus::Suspended);
    Notification::assertSentToTimes($member, MemberApproved::class, 1);
    Notification::assertNotSentTo($suspended, MemberApproved::class);
});

it('rejects a registration with a reason kept for organizers', function () {
    $member = User::factory()->pending()->create();

    $this->actingAs($this->admin)
        ->post("/admin/verifications/{$member->id}/reject", ['reason' => 'Name did not match the photo ID.'])
        ->assertSessionHas('status', "{$member->name}’s registration was rejected.");

    $member->refresh();
    expect($member->verification_status)->toBe(VerificationStatus::Rejected)
        ->and($member->account_status)->toBe(AccountStatus::Pending)
        ->and($member->rejection_reason)->toBe('Name did not match the photo ID.')
        ->and(AuditLog::query()->sole()->changes)->toBe(['reason' => 'Name did not match the photo ID.']);
    Notification::assertSentTo($member, MemberRejected::class, fn (MemberRejected $notification) => $notification->reason === 'Name did not match the photo ID.');
});

it('needs a reason to reject, and refuses to reject a verified member', function () {
    $pending = User::factory()->pending()->create();
    $verified = User::factory()->create();

    $this->actingAs($this->admin)
        ->post("/admin/verifications/{$pending->id}/reject", ['reason' => ''])
        ->assertSessionHasErrors(['reason' => 'The Reason field is required.']);

    $this->actingAs($this->admin)
        ->post("/admin/verifications/{$verified->id}/reject", ['reason' => 'Changed my mind'])
        ->assertSessionHasErrors(['reason' => 'This member is already verified. Suspend them from the members page instead.']);

    expect($pending->fresh()->verification_status)->toBe(VerificationStatus::PendingVerification)
        ->and($verified->fresh()->verification_status)->toBe(VerificationStatus::VerifiedManual)
        ->and(AuditLog::query()->count())->toBe(0);
    Notification::assertNothingSent();
});
