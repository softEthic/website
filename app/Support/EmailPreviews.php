<?php

namespace App\Support;

use App\Models\User;
use App\Notifications\MemberApproved;
use App\Notifications\MemberRejected;
use App\Notifications\NewRegistration;
use App\Notifications\RegistrationReceived;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\App;

/**
 * Every email the platform sends, rendered with sample people for previews
 * (admin settings, ADM-SET-05, and the local /dev/mail page). Nothing is
 * saved or sent. Add new emails here so organizers can see them.
 */
class EmailPreviews
{
    /**
     * @var list<string>
     */
    public const array EMAILS = ['reset-password', 'verify-email', 'registration-received', 'new-registration', 'member-approved', 'member-rejected'];

    /**
     * Each email with its name and when it's sent, in the current language.
     *
     * @return list<array{key: string, name: string, sentWhen: string}>
     */
    public static function all(): array
    {
        return array_map(fn (string $key): array => [
            'key' => $key,
            'name' => __("admin.emails.list.{$key}.name"),
            'sentWhen' => __("admin.emails.list.{$key}.sent_when"),
        ], self::EMAILS);
    }

    public static function exists(string $key): bool
    {
        return in_array($key, self::EMAILS, true);
    }

    /**
     * The email as members get it, in the given language.
     */
    public static function render(string $key, string $locale): MailMessage
    {
        App::setLocale($locale);

        $member = self::sample('Amélie', 'Cormier', 'amelie@example.org', $locale);
        $organizer = self::sample('Alex', 'Organizer', 'organizer@example.org', $locale);

        return match ($key) {
            'reset-password' => (new ResetPasswordNotification('preview-token'))->toMail($member),
            'verify-email' => (new VerifyEmailNotification)->toMail($member),
            'registration-received' => (new RegistrationReceived)->toMail($member),
            'member-approved' => (new MemberApproved)->toMail($member),
            'member-rejected' => (new MemberRejected(__('admin.emails.sample_reason')))->toMail($member),
            default => (new NewRegistration($member))->toMail($organizer),
        };
    }

    /**
     * A supported locale from user input, defaulting to English.
     */
    public static function locale(mixed $locale): string
    {
        /** @var list<string> $supported */
        $supported = config('app.supported_locales');

        return is_string($locale) && in_array($locale, $supported, true) ? $locale : (string) config('app.fallback_locale');
    }

    /**
     * A person who exists only for the preview (never saved).
     */
    private static function sample(string $firstName, string $lastName, string $email, string $locale): User
    {
        $user = new User(['first_name' => $firstName, 'last_name' => $lastName, 'email' => $email, 'locale' => $locale]);
        $user->forceFill(['id' => 1, 'name' => "{$firstName} {$lastName}"]);

        return $user;
    }
}
