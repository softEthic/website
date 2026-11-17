<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AccountGate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The pending-verification screen (AUTH-LOGIN-02). Guests, e.g. after
 * confirming their email, see what happens next; a signed-in pending member
 * also sees whether their email is confirmed (D19). Anyone else signed in is
 * sent to their own home.
 */
class PendingAccountController extends Controller
{
    public function __invoke(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if ($user instanceof User && ! AccountGate::isAwaitingVerification($user)) {
            return redirect(AccountGate::home($user));
        }

        return Inertia::render('auth/pending', [
            'emailConfirmed' => $user instanceof User ? $user->hasVerifiedEmail() : null,
        ]);
    }
}
