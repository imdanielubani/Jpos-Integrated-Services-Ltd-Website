<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Admin\SystemHealth;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MailSettingsTest extends TestCase
{
    private function senderCheck(): array
    {
        return collect(app(SystemHealth::class)->checks())->firstWhere('label', 'Sender address');
    }

    #[Test]
    public function the_sender_must_be_the_mailbox_that_signs_in(): void
    {
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.username' => 'info@example.test', 'mail.from.address' => 'support@example.test']);
        $this->assertFalse($this->senderCheck()['ok']);
        $this->assertStringContainsString('info@example.test', $this->senderCheck()['detail']);

        config(['mail.from.address' => 'INFO@example.test']);
        $this->assertTrue($this->senderCheck()['ok']);
    }

    #[Test]
    public function the_example_environment_points_at_stackmail(): void
    {
        $example = file_get_contents(base_path('.env.example'));

        $this->assertStringContainsString('MAIL_HOST=smtp.stackmail.com', $example);
        $this->assertStringContainsString('MAIL_PORT=465', $example);
        $this->assertStringContainsString('MAIL_SCHEME=smtps', $example);
        $this->assertMatchesRegularExpression('/^MAIL_PASSWORD=\s*$/m', $example);   // never a real password
    }
}
