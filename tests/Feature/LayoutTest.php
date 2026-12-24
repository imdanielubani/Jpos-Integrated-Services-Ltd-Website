<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LayoutTest extends TestCase
{
    #[Test]
    public function the_homepage_renders_with_complete_metadata(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('<html lang="en-NG"', false)
            ->assertSee('<link rel="canonical" href="'.url('/').'">', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('"@type":"Organization"', false)
            ->assertSee('Skip to content');
    }
}
