<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SiteExtrasTest extends TestCase
{
    #[Test]
    public function the_whatsapp_button_greets_with_the_page_name(): void
    {
        $this->get('/faq')
            ->assertSee('whatsapp-float', false)
            ->assertSee(rawurlencode('contacting you from the FAQ page'), false);
    }

    #[Test]
    public function every_page_carries_the_cookie_notice(): void
    {
        $this->get('/')->assertSee('aria-label="Cookie notice"', false)->assertSee('Essential only');
    }
}
