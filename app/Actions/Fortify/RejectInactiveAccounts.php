<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Support\AccountGate;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Login pipeline step after AttemptToAuthenticate: only active accounts get a
 * session (PLT-AUTH-02). Runs after the password check, so a wrong password
 * still gets the normal failed-login message and never reveals a status.
 */
class RejectInactiveAccounts
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function __invoke(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof User && ($redirect = AccountGate::deny($request, $user)) !== null) {
            return $redirect;
        }

        return $next($request);
    }
}
