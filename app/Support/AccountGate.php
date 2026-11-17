<?php

namespace App\Support;

use App\Enums\AccountStatus;
use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Who may go where once signed in (PLT-AUTH-02, D19). Active accounts use the
 * portals. Pending members stay signed in but only see their status screen;
 * suspended or rejected ones are signed out and sent to the "account
 * unavailable" screen. Used at login and on every signed-in request, so a
 * member suspended mid-session is signed out.
 */
class AccountGate
{
    /**
     * Say where a non-active user goes instead, signing them out unless they
     * are awaiting verification; null when they may continue.
     */
    public static function deny(Request $request, User $user): ?RedirectResponse
    {
        if ($user->isActive()) {
            return null;
        }

        if (self::isAwaitingVerification($user)) {
            return to_route('account.pending');
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('account.unavailable');
    }

    /**
     * Registered and not rejected, but not yet verified at a meetup.
     */
    public static function isAwaitingVerification(User $user): bool
    {
        return $user->account_status === AccountStatus::Pending
            && $user->verification_status !== VerificationStatus::Rejected;
    }

    /**
     * Where a signed-in user lands by default: their status screen while
     * pending, the admin console for admins, the member portal otherwise.
     */
    public static function home(User $user): string
    {
        return match (true) {
            self::isAwaitingVerification($user) => route('account.pending'),
            $user->isAdmin() => route('admin.dashboard'),
            default => route('member.dashboard'),
        };
    }
}
