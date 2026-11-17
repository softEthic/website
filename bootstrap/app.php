<?php

use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\PreviewCmsDraft;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\TrackLastActivity;
use App\Models\User;
use App\Support\AccountGate;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->encryptCookies(except: ['sidebar_state', 'cms_editor_layout']);

        $middleware->web(append: [
            SetLocale::class,
            PreviewCmsDraft::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
            TrackLastActivity::class,
        ]);

        // Signed-in users who open /login or Join Us go to their own home (AUTH-LOGIN-04).
        $middleware->redirectUsersTo(fn (Request $request): string => $request->user() instanceof User
            ? AccountGate::home($request->user())
            : route('home'));

        $middleware->alias([
            'active' => EnsureAccountIsActive::class,
            'admin' => EnsureUserIsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // A form left open past the session lifetime (e.g. sign in) fails the
        // CSRF check: go back with a message instead of Inertia's error modal
        // (Inertia docs › CSRF protection › Handling mismatches).
        $exceptions->respond(function (Response $response, Throwable $exception, Request $request): Response {
            if ($response->getStatusCode() === 419 && ! $request->expectsJson() && ! $request->isAttemptingPrecognition()) {
                return back()->with('status', __('common.page_expired'));
            }

            return $response;
        });
    })->create();
