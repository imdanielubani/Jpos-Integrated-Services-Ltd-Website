<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CheckCommandTest extends TestCase
{
    #[Test]
    public function it_lists_what_needs_attention_without_revealing_the_dashboard_address(): void
    {
        $this->artisan('jpos:check')
            ->expectsOutputToContain('Live mode')
            ->doesntExpectOutputToContain('team-desk')
            ->assertSuccessful();
    }

    #[Test]
    public function strict_mode_fails_when_something_needs_attention(): void
    {
        // The test environment is not production, so live mode needs attention.
        $this->artisan('jpos:check --strict')->assertFailed();
    }
}
