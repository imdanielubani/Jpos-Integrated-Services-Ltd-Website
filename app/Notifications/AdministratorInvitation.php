<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Mail\RenderedEmail;
use App\Mail\TemplatedMail;
use App\Models\EmailLog;
use App\Models\EmailTemplate;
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

    /** Uses the editable invitation template, falling back to built in wording if it is missing. */
    public function toMail(object $notifiable): MailMessage|TemplatedMail
    {
        $template = EmailTemplate::where('key', 'account_invitation')->first();
        if ($template) {
            $values = [
                'name' => $notifiable->name,
                'inviter' => $this->invitedBy ?? 'A Super Admin',
                'role' => method_exists($notifiable, 'getRoleNames') ? (string) $notifiable->getRoleNames()->first() : '',
                'link' => $this->url,
                'expires' => (string) config('auth.passwords.users.expire', 60),
            ];
            // The link itself is never logged; only the subject and recipient are.
            $log = EmailLog::create([
                'template_key' => 'account_invitation', 'recipient' => mb_strtolower($notifiable->email),
                'subject' => RenderedEmail::make($template, $values)->subject(), 'status' => 'queued',
            ]);

            return (new TemplatedMail('account_invitation', $values, $log->id))->to($notifiable->email);
        }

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
