<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\EmailLog;
use App\Models\EmailTemplate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends dashboard emails. Every attempt is logged; a mail problem is
 * recorded and never stops the visitor's form from being saved.
 */
final class Mailer
{
    /** @param array<string, scalar|null> $values */
    public function send(string $key, ?string $to, array $values, bool $test = false): ?EmailLog
    {
        $template = EmailTemplate::where('key', $key)->first();
        if (! $template || (! $template->is_enabled && ! $test) || ! filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return null;
        }

        $log = EmailLog::create([
            'template_key' => $key,
            'recipient' => mb_strtolower((string) $to),
            'subject' => RenderedEmail::make($template, $values)->subject(),
            'status' => 'queued',
            'is_test' => $test,
        ]);

        try {
            Mail::to($to)->queue(new TemplatedMail($key, $values, $log->id));
        } catch (Throwable $e) {
            $log->update(['status' => 'failed', 'error' => mb_substr($e->getMessage(), 0, 500)]);
            Log::warning('Email could not be sent', ['template' => $key, 'log' => $log->id, 'error' => $e->getMessage()]);
            FailureAlert::raise($log);
        }

        return $log->fresh();
    }
}
