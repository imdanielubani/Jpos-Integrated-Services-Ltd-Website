<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class AdministratorInvitation extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $url,
        private readonly ?string $invitedBy = null,
    ) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $minutes = (int) config('auth.passwords.users.expire', 60);

        return (new MailMessage)
            ->subject('Your '.config('jpos.short_name').' dashboard account')
            ->greeting("Hello {$notifiable->name},")
            ->line(($this->invitedBy ? "{$this->invitedBy} has" : 'You have been').' invited you to the '.config('jpos.name').' website dashboard.')
            ->line('Choose your password to finish setting up your account.')
            ->action('Choose a password', $this->url)
            ->line("This link works once and expires in {$minutes} minutes. If it has expired, use Forgot your password on the sign in page.")
            ->line('If you were not expecting this, you can ignore this email.');
    }
}
