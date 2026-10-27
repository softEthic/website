<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Tells organizers someone joined and waits for verification (AUTH-REG-06).
 */
class NewRegistration extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly User $member) {}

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
        return (new MailMessage)
            ->subject(__('mail.new_registration.subject', ['name' => $this->member->name]))
            ->line(__('mail.new_registration.intro', ['name' => $this->member->name]))
            ->action(__('mail.new_registration.action'), route('admin.verifications.index'));
    }
}
