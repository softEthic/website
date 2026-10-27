<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\AccountGate;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Signs out a member whose account stops being active while they're signed
 * in, e.g. suspended by an organizer (PLT-AUTH-02).
 */
class EnsureAccountIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof User && ($redirect = AccountGate::deny($request, $user)) !== null) {
            return $redirect;
        }

        return $next($request);
    }
}
