<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;

/**
 * Email address verification, sent at registration and on request: queued,
 * in the member's language (PLT-APP-10), wording in lang/{en,fr}/mail.php.
 */
class VerifyEmailNotification extends VerifyEmail implements ShouldQueue
{
    use Queueable;

    /**
     * New members can't sign in to ask for a new link until they're verified
     * at a meetup, so the link lasts a week.
     */
    public const int LINK_VALID_DAYS = 7;

    /**
     * Always our own message: the framework's `toMailUsing()` hook isn't used.
     *
     * @param  User  $notifiable
     */
    public function toMail($notifiable): MailMessage
    {
        return $this->buildMailMessage($this->verificationUrl($notifiable));
    }

    /**
     * A signed link to our confirm route, which works without signing in.
     *
     * @param  User  $notifiable
     */
    protected function verificationUrl($notifiable): string
    {
        return URL::temporarySignedRoute('email.confirm', now()->addDays(self::LINK_VALID_DAYS), [
            'user' => $notifiable->getKey(),
            'hash' => sha1($notifiable->getEmailForVerification()),
        ]);
    }

    /**
     * @param  string  $url
     */
    protected function buildMailMessage($url): MailMessage
    {
        return (new MailMessage)
            ->subject(__('mail.verify_email.subject'))
            ->line(__('mail.verify_email.intro'))
            ->action(__('mail.verify_email.action'), $url)
            ->line(__('mail.verify_email.ignore'));
    }
}
