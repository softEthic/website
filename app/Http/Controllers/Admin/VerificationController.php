<?php

namespace App\Http\Controllers\Admin;

use App\Actions\RejectMember;
use App\Actions\VerifyMember;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectMemberRequest;
use App\Http\Resources\PendingMemberResource;
use App\Models\User;
use App\Support\TableQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The verification queue (ADM-VER): members who joined and wait to be
 * verified in person, oldest first, with their Join Us answers.
 */
class VerificationController extends Controller
{
    public function index(Request $request): Response
    {
        $table = TableQuery::for(
            User::query()
                ->where('verification_status', VerificationStatus::PendingVerification)
                ->with(['volunteerApplication', 'skills.skill']),
            $request,
        )
            ->sortable(['created_at', 'name'], default: 'created_at', direction: 'asc')
            ->searchable(['name', 'email', 'phone']);

        return Inertia::render('admin/verifications/index', [
            'members' => PendingMemberResource::collection($table->paginate()),
            'table' => $table->state(),
        ]);
    }

    public function verify(Request $request, User $member, VerifyMember $verify): RedirectResponse
    {
        /** @var User $organizer */
        $organizer = $request->user();
        $verified = $verify->handle($member, $organizer);

        return back()->with('status', $verified
            ? __('admin.verifications.flash.verified', ['name' => $member->name])
            : __('admin.verifications.flash.already_verified', ['name' => $member->name]));
    }

    public function reject(RejectMemberRequest $request, User $member, RejectMember $reject): RedirectResponse
    {
        /** @var User $organizer */
        $organizer = $request->user();
        $reject->handle($member, $organizer, $request->string('reason')->toString());

        return back()->with('status', __('admin.verifications.flash.rejected', ['name' => $member->name]));
    }
}
