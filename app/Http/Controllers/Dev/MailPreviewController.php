<?php

namespace App\Http\Controllers\Dev;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\NewRegistration;
use App\Notifications\RegistrationReceived;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\App;

/**
 * Local-only previews of every email, rendered in the browser in English or
 * French (routes/dev.php). Uses sample people; nothing is saved or sent.
 */
class MailPreviewController extends Controller
{
    /**
     * Every email the app sends: key → description.
     *
     * @var array<string, string>
     */
    public const array EMAILS = [
        'reset-password' => 'Password reset (Forgot your password?)',
        'verify-email' => 'Confirm your email (sent at registration and on request)',
        'registration-received' => 'We received your request (to the new member)',
        'new-registration' => 'Someone wants to join (to organizers)',
    ];

    public function index(): View
    {
        abort_unless(app()->isLocal(), 404);

        return view('dev.mail', ['emails' => self::EMAILS, 'locales' => config('app.supported_locales')]);
    }

    public function show(Request $request, string $email): MailMessage
    {
        abort_unless(app()->isLocal() && array_key_exists($email, self::EMAILS), 404);

        /** @var list<string> $locales */
        $locales = config('app.supported_locales');
        $locale = in_array($request->query('locale'), $locales, true) ? (string) $request->query('locale') : 'en';
        App::setLocale($locale);

        $member = $this->sample('Amélie', 'Cormier', 'amelie@example.org', $locale);
        $organizer = $this->sample('Jeff', 'Organizer', 'organizer@example.org', $locale);

        return match ($email) {
            'reset-password' => (new ResetPasswordNotification('preview-token'))->toMail($member),
            'verify-email' => (new VerifyEmailNotification)->toMail($member),
            'registration-received' => (new RegistrationReceived)->toMail($member),
            default => (new NewRegistration($member))->toMail($organizer),
        };
    }

    /**
     * A person who exists only for the preview (never saved).
     */
    private function sample(string $firstName, string $lastName, string $email, string $locale): User
    {
        $user = new User(['first_name' => $firstName, 'last_name' => $lastName, 'email' => $email, 'locale' => $locale]);
        $user->forceFill(['id' => 1, 'name' => "{$firstName} {$lastName}"]);

        return $user;
    }
}
