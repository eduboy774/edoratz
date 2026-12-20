<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Sent straight away, not queued, so the private link is never stored in the queue. */
class StaffInvitation extends Notification
{
    public function __construct(private string $link) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Edora Group admin account')
            ->line('An account has been made for you on the Edora Group website.')
            ->line('Choose your password to sign in. The link works once, for 24 hours.')
            ->action('Choose a password', $this->link);
    }
}
