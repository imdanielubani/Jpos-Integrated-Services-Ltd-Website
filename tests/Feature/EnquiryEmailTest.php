<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\RenderedEmail;
use App\Mail\TemplatedMail;
use App\Models\EmailLog;
use App\Models\EmailTemplate;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class EnquiryEmailTest extends TestCase
{
    private function contact(array $overrides = []): void
    {
        $this->post('/contact', [
            'topic' => 'general', 'name' => 'Test Visitor', 'email' => 'visitor@example.com',
            'message' => 'Hello <script>alert(1)</script> team.', 'consent' => '1', ...$overrides,
        ]);
    }

    #[Test]
    public function an_enquiry_emails_the_team_and_confirms_to_the_visitor(): void
    {
        Mail::fake();
        config(['jpos.mail.notify_general' => 'general@example.test']);

        $this->contact();

        Mail::assertQueued(TemplatedMail::class, fn (TemplatedMail $m) => $m->templateKey === 'team_contact' && $m->hasTo('general@example.test'));
        Mail::assertQueued(TemplatedMail::class, fn (TemplatedMail $m) => $m->templateKey === 'customer_contact' && $m->hasTo('visitor@example.com'));
        $this->assertSame(2, EmailLog::count());
    }

    #[Test]
    public function delivered_emails_are_logged_as_sent_with_visitor_text_escaped(): void
    {
        config(['mail.default' => 'array', 'queue.default' => 'sync']);

        $this->contact();

        $this->assertSame(['sent'], EmailLog::pluck('status')->unique()->values()->all());
        $sent = app('mailer')->getSymfonyTransport()->messages();
        $team = collect($sent)->first(fn ($m) => str_contains($m->getOriginalMessage()->getSubject(), 'New message'));
        $html = $team->getOriginalMessage()->getHtmlBody();
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringNotContainsString('<script>', $html);
    }

    #[Test]
    public function a_switched_off_template_is_not_sent(): void
    {
        Mail::fake();
        EmailTemplate::where('key', 'customer_contact')->update(['is_enabled' => false]);

        $this->contact();

        Mail::assertQueued(TemplatedMail::class, 1);
    }

    #[Test]
    public function placeholders_are_filled_and_unknown_ones_removed(): void
    {
        $template = new EmailTemplate(['subject' => 'Ref {reference} {nonsense}', 'heading' => 'Hi', 'body' => 'Body', 'variables' => ['reference']]);

        $this->assertSame('Ref JL-1 ', RenderedEmail::make($template, ['reference' => 'JL-1'])->subject());
    }

    #[Test]
    public function every_standard_template_exists(): void
    {
        $this->assertSame(17, EmailTemplate::count());
        $this->assertTrue(EmailTemplate::where('key', 'customer_reply')->exists());
    }
}
