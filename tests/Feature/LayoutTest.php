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

    #[Test]
    public function the_footer_carries_contact_details_and_the_responsible_drinking_notice(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(config('jpos.contact.phone_primary'))
            ->assertSee('mailto:'.config('jpos.contact.email'), false)
            ->assertSee('https://wa.me/'.config('jpos.whatsapp.number'), false)
            ->assertSee(config('jpos.spirits.responsible_drinking'))
            ->assertSee(route('privacy'))
            ->assertSee(route('terms'));
    }

    #[Test]
    public function the_website_has_a_logo_preloader_that_always_closes(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('class="preloader"', false)
            ->assertSee('preloader__mark', false)
            ->assertSee("h.classList.add('preloading')", false)
            ->assertSee('w.setTimeout(done, 3000)', false);
    }
}
