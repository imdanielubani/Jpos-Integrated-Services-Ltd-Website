<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Tells the team in the dashboard that a lead or booking enquiry arrived.
 * Stored without contact details, which are only shown on the record.
 */
final class NewEnquiry extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $title,
        private readonly string $body,
        private readonly string $route,
        private readonly int $recordId,
        private readonly string $division,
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
            'division' => $this->division,
        ];
    }
}
