<?php

namespace App\Support;

use App\Enums\AccountStatus;
use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Who may stay signed in (PLT-AUTH-02): only active accounts. Pending
 * members are sent to the "pending verification" screen; suspended or
 * rejected ones to the "account unavailable" screen. Used at login and on
 * every signed-in request, so a member suspended mid-session is signed out.
 */
class AccountGate
{
    /**
     * Sign a non-active user out and say where to send them; null when they may continue.
     */
    public static function deny(Request $request, User $user): ?RedirectResponse
    {
        if ($user->isActive()) {
            return null;
        }

        $route = $user->account_status === AccountStatus::Pending && $user->verification_status !== VerificationStatus::Rejected
            ? 'account.pending'
            : 'account.unavailable';

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route($route);
    }
}
