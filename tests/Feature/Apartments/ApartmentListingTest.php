<?php

declare(strict_types=1);

namespace Tests\Feature\Apartments;

use App\Content\ContentCache;
use App\Models\Apartment;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ApartmentListingTest extends TestCase
{
    /** Books the duplex from 12 to 15 days ahead, as the team would in the dashboard. */
    private function blockDuplex(): void
    {
        Apartment::where('slug', 'two-bedroom-duplex-abuja')->firstOrFail()->blockedDates()->create([
            'starts_on' => now()->addDays(12)->toDateString(),
            'ends_on' => now()->addDays(15)->toDateString(),
        ]);
        ContentCache::flushAll();
    }

    #[Test]
    public function it_lists_every_apartment_with_search_and_filters(): void
    {
        $this->get(route('apartments.index'))
            ->assertOk()
            ->assertSee('3 apartments')
            ->assertSee('Two Bedroom Duplex')
            ->assertSee('Three Bedroom Residence')
            ->assertSee('One Bedroom Suite')
            ->assertSee('aria-label="Filter by location"', false)
            ->assertSee('name="sort"', false);
    }

    #[Test]
    public function it_filters_by_bedrooms(): void
    {
        $this->get(route('apartments.index', ['bedrooms' => 2]))
            ->assertOk()
            ->assertSee('2 apartments')
            ->assertDontSee('One Bedroom Suite');
    }

    #[Test]
    public function it_sorts_by_price(): void
    {
        $this->get(route('apartments.index', ['sort' => 'price-asc']))
            ->assertOk()
            ->assertSeeInOrder(['One Bedroom Suite', 'Two Bedroom Duplex', 'Three Bedroom Residence']);
    }

    #[Test]
    public function it_hides_apartments_blocked_for_the_requested_dates(): void
    {
        $this->blockDuplex();

        // The duplex is blocked from 12 to 15 days ahead.
        $this->get(route('apartments.index', [
            'checkin' => now()->addDays(13)->format('Y-m-d'),
            'checkout' => now()->addDays(14)->format('Y-m-d'),
        ]))
            ->assertOk()
            ->assertDontSee('Two Bedroom Duplex')
            ->assertSee('for 1 night');
    }

    #[Test]
    public function it_offers_whatsapp_when_nothing_matches(): void
    {
        $this->get(route('apartments.index', ['location' => 'lagos']))
            ->assertOk()
            ->assertSee('0 apartments')
            ->assertSee('We have no apartments listed in Lagos')
            ->assertSee('wa.me', false);
    }

    #[Test]
    public function it_ignores_invalid_dates_in_old_links_without_failing(): void
    {
        $this->get(route('apartments.index', ['checkin' => '2000-01-01']))
            ->assertOk()
            ->assertSee('3 apartments');
    }
}
