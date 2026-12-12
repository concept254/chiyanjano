<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SiteMessage extends Notification
{
    /** @param list<string> $lines */
    public function __construct(
        public string $subject,
        public array $lines,
        public ?string $actionLabel = null,
        public ?string $actionUrl = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)->subject($this->subject)->greeting('Hello,');
        foreach ($this->lines as $line) {
            $mail->line($line);
        }
        if ($this->actionUrl) {
            $mail->action($this->actionLabel, $this->actionUrl);
        }

        return $mail->salutation('Chiyanjano Social and Mental Wellness');
    }
}
