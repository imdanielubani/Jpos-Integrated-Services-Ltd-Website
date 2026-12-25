<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * A dashboard alert about something other than a new enquiry, such as a
 * lead handed to someone or an email that could not be sent. Like enquiry
 * alerts, it never holds contact details.
 */
final class TeamAlert extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $title,
        private readonly string $body,
        private readonly string $route,
        private readonly ?int $recordId = null,
        private readonly string $kind = 'alert',
    ) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'route' => $this->route,
            'id' => $this->recordId,
            'kind' => $this->kind,
        ];
    }
}
