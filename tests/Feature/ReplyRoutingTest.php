<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Setting;
use App\Settings\Settings;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

/**
 * Customers see a no reply sender, their replies reach support, and the
 * team can answer an enquiry by pressing Reply.
 */
final class ReplyRoutingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'mail.default' => 'array', 'queue.default' => 'sync',
            'mail.from.address' => 'noreply@example.test',
            'jpos.mail.reply_to' => 'support@example.test',
            'jpos.mail.team_inbox' => 'support@example.test',
        ]);
    }

    /** @return array<string, Email> keyed by recipient */
    private function sendContactForm(): array
    {
        $this->post('/contact', [
            'topic' => 'general', 'name' => 'Ada Visitor', 'email' => 'ada@example.test',
            'message' => 'Please call me back.', 'consent' => '1',
        ])->assertRedirect();

        return collect(app('mailer')->getSymfonyTransport()->messages())
            ->mapWithKeys(fn ($sent) => [$sent->getOriginalMessage()->getTo()[0]->getAddress() => $sent->getOriginalMessage()])
            ->all();
    }

    #[Test]
    public function the_customer_sees_noreply_and_replies_reach_support(): void
    {
        $email = $this->sendContactForm()['ada@example.test'];

        $this->assertSame('noreply@example.test', $email->getFrom()[0]->getAddress());
        $this->assertSame('support@example.test', $email->getReplyTo()[0]->getAddress());
    }

    #[Test]
    public function the_enquiry_reaches_support_and_reply_answers_the_customer(): void
    {
        $email = $this->sendContactForm()['support@example.test'];

        $this->assertSame('noreply@example.test', $email->getFrom()[0]->getAddress());
        $this->assertSame('ada@example.test', $email->getReplyTo()[0]->getAddress());
    }

    #[Test]
    public function a_blank_dashboard_field_keeps_the_value_from_env(): void
    {
        Setting::updateOrCreate(['key' => 'mail.reply_to'], ['value' => null]);
        app(Settings::class)->flush();
        app(Settings::class)->apply();

        $this->assertSame('support@example.test', config('jpos.mail.reply_to'));
    }
}
