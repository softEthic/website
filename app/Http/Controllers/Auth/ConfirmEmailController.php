<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;

/**
 * Confirms an email address from the link in the verification email
 * (AUTH-PWD-03). Unlike Fortify's own link it works without signing in,
 * because new members stay signed out until an organizer verifies them.
 * The link is signed and expiring, and carries the email's hash.
 */
class ConfirmEmailController extends Controller
{
    public function __invoke(User $user, string $hash): RedirectResponse
    {
        abort_unless(hash_equals(sha1($user->getEmailForVerification()), $hash), 403);

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return to_route($user->isActive() ? 'login' : 'account.pending')
            ->with('status', __('pages.verify_email.confirmed'));
    }
}
