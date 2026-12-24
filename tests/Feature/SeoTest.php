<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SeoTest extends TestCase
{
    #[Test]
    public function the_sitemap_lists_public_pages_but_not_age_gated_ones(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('apartments.show', 'two-bedroom-duplex-abuja'), false)
            ->assertSee(route('blog.show', 'questions-to-ask-before-buying-land'), false)
            ->assertSee('<lastmod>2026-11-04</lastmod>', false)
            ->assertDontSee('/spirits', false);
    }

    #[Test]
    public function preview_builds_ask_search_engines_to_stay_away(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');
    }

    #[Test]
    public function live_production_builds_publish_the_sitemap(): void
    {
        config(['jpos.preview_mode' => false]);
        $this->app['env'] = 'production';

        $this->get('/robots.txt')
            ->assertSee('Disallow: /apartments/*/book')
            ->assertSee('Sitemap: '.route('sitemap'));
    }

    #[Test]
    public function pages_carry_canonical_and_social_metadata(): void
    {
        $this->get('/about')
            ->assertSee('<link rel="canonical" href="'.route('about').'">', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('"@type":"Organization"', false);
    }
}
