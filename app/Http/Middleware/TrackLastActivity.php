<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Records when a signed-in user was last active, for monthly active users
 * (PLT-AUTH-04). Writes at most once every 15 minutes per user, and doesn't
 * touch `updated_at`.
 */
class TrackLastActivity
{
    public const int INTERVAL_MINUTES = 15;

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $user = $request->user();

        if ($user instanceof User && ($user->last_active_at === null || $user->last_active_at->lte(now()->subMinutes(self::INTERVAL_MINUTES)))) {
            User::withoutTimestamps(fn () => $user->forceFill(['last_active_at' => now()])->saveQuietly());
        }

        return $response;
    }
}
