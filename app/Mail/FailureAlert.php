<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\EmailLog;
use App\Models\EmailTemplate;
use App\Models\User;
use App\Notifications\TeamAlert;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Throwable;

/**
 * Tells the people who look after emails that one could not be sent, so a
 * customer is never left waiting without anyone knowing. Test sends are
 * left out, since the sender already sees the result.
 */
final class FailureAlert
{
    public static function raise(EmailLog $log): void
    {
        if ($log->is_test) {
            return;
        }

        try {
            $name = EmailTemplate::where('key', $log->template_key)->value('name') ?? 'An email';
            $people = User::query()->where('is_active', true)->with('roles.permissions', 'permissions')->get()
                ->filter(fn (User $user): bool => $user->can('emails.logs') || $user->can('emails.manage'))
                ->values();

            Notification::send($people, new TeamAlert(
                title: 'An email could not be sent',
                body: "{$name} failed to send. Open the email log to try it again.",
                route: 'admin.emails.logs',
                kind: 'email_failed',
            ));
        } catch (Throwable $e) {
            // The failure itself is already in the email log, so this must never break anything further.
            Log::warning('Could not raise the email failure alert', ['log' => $log->id, 'error' => $e->getMessage()]);
        }
    }
}
