<?php

namespace App\Providers;

use App\Actions\Fortify\RejectInactiveAccounts;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Http\Responses\LoginResponse;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Laravel\Fortify\Actions\AttemptToAuthenticate;
use Laravel\Fortify\Actions\CanonicalizeUsername;
use Laravel\Fortify\Actions\EnsureLoginIsNotThrottled;
use Laravel\Fortify\Actions\PrepareAuthenticatedSession;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Laravel\Fortify\Fortify;

/**
 * Sign in, sign out, password reset, email verification and password
 * confirmation (PLT-AUTH-01). Fortify defines the routes; each screen is an
 * Inertia page in resources/js/pages/auth.
 */
class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Failed sign-in attempts allowed per minute for one email and IP (PLT-AUTH-03).
     */
    public const int LOGIN_ATTEMPTS_PER_MINUTE = 5;

    /**
     * Join Us submissions (and their live validation) allowed per minute per IP (PLT-AUTH-03).
     * Applied to the registration routes with `throttle:registration` (AUTH-REG-06).
     */
    public const int REGISTRATIONS_PER_MINUTE = 10;

    /**
     * Live field checks (Precognition) allowed per minute per IP on the login
     * and Join Us forms. They never sign in or save anything, but each blur
     * sends one, so they get their own, larger budget instead of using up
     * the real attempts above.
     */
    public const int LIVE_CHECKS_PER_MINUTE = 60;

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(LoginResponseContract::class, LoginResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        $this->configureViews();
        $this->configureLoginPipeline();
        $this->configureRateLimiting();
    }

    private function configureViews(): void
    {
        Fortify::loginView(fn () => Inertia::render('auth/login'));
        Fortify::requestPasswordResetLinkView(fn () => Inertia::render('auth/forgot-password'));
        Fortify::resetPasswordView(fn (Request $request) => Inertia::render('auth/reset-password', [
            'token' => $request->route('token'),
            'email' => $request->query('email'),
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]));
        Fortify::verifyEmailView(fn () => Inertia::render('auth/verify-email'));
        Fortify::confirmPasswordView(fn () => Inertia::render('auth/confirm-password'));
    }

    /**
     * Fortify's default pipeline (docs: "Customizing the Authentication
     * Pipeline") plus the account status check after the password check.
     */
    private function configureLoginPipeline(): void
    {
        Fortify::authenticateThrough(fn (Request $request): array => array_values(array_filter([
            config('fortify.limiters.login') ? null : EnsureLoginIsNotThrottled::class,
            config('fortify.lowercase_usernames') ? CanonicalizeUsername::class : null,
            AttemptToAuthenticate::class,
            RejectInactiveAccounts::class,
            PrepareAuthenticatedSession::class,
        ])));
    }

    private function configureRateLimiting(): void
    {
        RateLimiter::for('login', function (Request $request) {
            if ($request->isAttemptingPrecognition()) {
                return $this->liveCheckLimit($request);
            }

            $throttleKey = Str::transliterate(Str::lower((string) $request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(self::LOGIN_ATTEMPTS_PER_MINUTE)->by($throttleKey);
        });

        RateLimiter::for('registration', fn (Request $request) => $request->isAttemptingPrecognition()
            ? $this->liveCheckLimit($request)
            : Limit::perMinute(self::REGISTRATIONS_PER_MINUTE)->by((string) $request->ip()));
    }

    private function liveCheckLimit(Request $request): Limit
    {
        return Limit::perMinute(self::LIVE_CHECKS_PER_MINUTE)->by('live-check|'.$request->ip());
    }
}
