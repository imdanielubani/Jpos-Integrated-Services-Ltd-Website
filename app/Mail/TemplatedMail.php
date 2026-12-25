<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\EmailLog;
use App\Models\EmailTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;
use Throwable;

/** One email built from a dashboard template, logged from queue to delivery. */
final class TemplatedMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [60, 300];

    /** @param array<string, scalar|null> $values */
    public function __construct(
        public readonly string $templateKey,
        public readonly array $values,
        public readonly ?int $logId = null,
    ) {}

    public function envelope(): Envelope
    {
        $replyTo = $this->replyAddress();

        return new Envelope(
            from: new Address((string) config('mail.from.address'), (string) (config('jpos.mail.from_name') ?: config('mail.from.name'))),
            replyTo: $replyTo ? [new Address($replyTo)] : [],
            subject: $this->rendered()->subject(),
        );
    }

    /**
     * Team emails about an enquiry reply straight to the customer. Every other
     * email replies to the support inbox, so a no reply sender is never a dead end.
     */
    private function replyAddress(): ?string
    {
        $customer = (string) ($this->values['email'] ?? '');
        if ($this->rendered()->template->audience === 'team' && filter_var($customer, FILTER_VALIDATE_EMAIL)) {
            return $customer;
        }

        return config('jpos.mail.reply_to') ?: config('jpos.contact.email');
    }

    public function headers(): Headers
    {
        return new Headers(text: $this->logId ? ['X-Jpos-Log' => (string) $this->logId] : []);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.templated',
            text: 'emails.templated-text',
            with: ['email' => $this->rendered(), 'recipient' => $this->to[0]['address'] ?? null],
        );
    }

    public function rendered(): RenderedEmail
    {
        return RenderedEmail::make(EmailTemplate::where('key', $this->templateKey)->firstOrFail(), $this->values);
    }

    /** Called by the queue when every attempt has failed. */
    public function failed(Throwable $exception): void
    {
        if ($this->logId) {
            EmailLog::whereKey($this->logId)->update(['status' => 'failed', 'error' => mb_substr($exception->getMessage(), 0, 500)]);
            if ($log = EmailLog::find($this->logId)) {
                FailureAlert::raise($log);
            }
        }
    }
}
