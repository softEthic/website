<?php

namespace App\Notifications;

use App\Cms\Cms;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Welcome email after an organizer verifies a member (ADM-VER-03): sign-in
 * link, the Slack invite from the site settings (DATA-SLACK-01) and first
 * steps. Queued, in the member's language.
 */
class MemberApproved extends Notification implements ShouldQueue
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
        $slackInviteUrl = app(Cms::class)->global('site')['slackInviteUrl'] ?? null;

        $message = (new MailMessage)
            ->subject(__('mail.member_approved.subject'))
            ->greeting(__('mail.member_approved.greeting', ['name' => $notifiable->first_name ?? $notifiable->name]))
            ->line(__('mail.member_approved.intro'))
            ->action(__('mail.member_approved.sign_in'), route('login'));

        if (is_string($slackInviteUrl) && $slackInviteUrl !== '') {
            $message->line(__('mail.member_approved.slack', ['url' => $slackInviteUrl]));
        }

        return $message
            ->line(__('mail.member_approved.first_steps'))
            ->line(__('mail.member_approved.step_profile'))
            ->line(__('mail.member_approved.step_projects'))
            ->line(__('mail.member_approved.step_meetup'));
    }
}
