<?php

namespace App\Notifications;

use App\Cms\Cms;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * "We received your request" to a new member, in their language (AUTH-REG-06).
 */
class RegistrationReceived extends Notification implements ShouldQueue
{
    use Queueable;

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
        $meetup = app(Cms::class)->global('site')['meetup'] ?? [];

        $message = (new MailMessage)
            ->subject(__('mail.registration_received.subject'))
            ->greeting(__('mail.registration_received.greeting', ['name' => $notifiable->first_name ?? $notifiable->name]))
            ->line(__('mail.registration_received.intro'));

        if (is_array($meetup) && ($meetup['day'] ?? '') !== '') {
            $message->line(__('mail.registration_received.meetup', [
                'day' => __('mail.footer.days.'.$meetup['day']),
                'time' => $meetup['startTime'],
                'location' => $meetup['location'],
            ]));
        }

        return $message
            ->line(__('mail.registration_received.confirm_email'))
            ->line(__('mail.registration_received.id'))
            ->line(__('mail.registration_received.next'));
    }
}
