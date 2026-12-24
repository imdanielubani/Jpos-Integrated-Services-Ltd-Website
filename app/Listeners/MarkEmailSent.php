<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\EmailLog;
use Illuminate\Mail\Events\MessageSent;

/** Marks a logged email as sent once the mail server has accepted it. */
final class MarkEmailSent
{
    public function handle(MessageSent $event): void
    {
        $id = $event->message->getHeaders()->get('X-Jpos-Log')?->getBodyAsString();
        if ($id && ctype_digit($id)) {
            EmailLog::whereKey((int) $id)->update(['status' => 'sent', 'sent_at' => now(), 'error' => null]);
        }
    }
}
