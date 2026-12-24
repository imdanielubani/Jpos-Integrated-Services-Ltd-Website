<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SecurityHeadersTest extends TestCase
{
    #[Test]
    public function pages_send_baseline_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $csp = $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
    }

    #[Test]
    public function the_inline_script_carries_the_policy_nonce(): void
    {
        $response = $this->get('/');
        preg_match("/'nonce-([^']+)'/", $response->headers->get('Content-Security-Policy'), $match);

        $this->assertNotEmpty($match[1] ?? null);
        $response->assertSee('<script nonce="'.$match[1].'">', false);
    }

    #[Test]
    public function forms_are_protected_against_cross_site_requests(): void
    {
        $this->get('/contact')->assertSee('name="_token"', false);
    }
}
