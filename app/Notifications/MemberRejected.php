<?php

namespace App\Notifications;

use App\Cms\Cms;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Tells someone their registration was declined (ADM-VER-03): the reason
 * the organizer gave and who to contact. Queued, in their language.
 */
class MemberRejected extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly string $reason) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(User $notifiable): MailMessage
    {
        $contactEmail = app(Cms::class)->global('site')['contactEmail'] ?? null;

        $message = (new MailMessage)
            ->subject(__('mail.member_rejected.subject'))
            ->greeting(__('mail.member_rejected.greeting', ['name' => $notifiable->first_name ?? $notifiable->name]))
            ->line(__('mail.member_rejected.intro'))
            ->line(__('mail.member_rejected.reason', ['reason' => $this->reason]));

        return is_string($contactEmail) && $contactEmail !== ''
            ? $message->line(__('mail.member_rejected.contact_email', ['email' => $contactEmail]))
            : $message->line(__('mail.member_rejected.contact_page'))->action(__('mail.member_rejected.contact_action'), route('contact'));
    }
}
