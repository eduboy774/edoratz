<?php

namespace App\Notifications;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Tells staff about a new enquiry (FR-12). Queued, so the visitor does not wait for the mail server. */
class NewEnquiry extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Enquiry $enquiry) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // A plain view, not Markdown: a visitor's message must not be able to add links to the email.
        $mail = (new MailMessage)
            ->subject("New enquiry for {$this->enquiry->company->name}")
            ->view('mail.new-enquiry', ['enquiry' => $this->enquiry]);

        return $this->enquiry->email ? $mail->replyTo($this->enquiry->email, $this->enquiry->name) : $mail;
    }
}
