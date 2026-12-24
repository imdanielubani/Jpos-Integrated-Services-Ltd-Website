<?php

declare(strict_types=1);

namespace Tests\Feature\Content;

use App\Content\ApartmentSearch;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ApartmentSearchTest extends TestCase
{
    #[Test]
    public function it_accepts_a_valid_search(): void
    {
        $checkin = CarbonImmutable::today()->addDays(3)->format('Y-m-d');
        $checkout = CarbonImmutable::today()->addDays(6)->format('Y-m-d');

        $search = ApartmentSearch::fromQuery([
            'location' => 'abuja', 'checkin' => $checkin, 'checkout' => $checkout, 'guests' => '2',
        ]);

        $this->assertSame('abuja', $search->location);
        $this->assertSame(2, $search->guests);
        $this->assertSame(3, $search->nights());
        $this->assertTrue($search->errors->isEmpty());
        $this->assertSame(['location' => 'abuja', 'checkin' => $checkin, 'checkout' => $checkout, 'guests' => 2], $search->toQuery());
    }

    #[Test]
    public function it_rejects_past_check_in_dates_and_drops_the_dependent_checkout(): void
    {
        $search = ApartmentSearch::fromQuery([
            'checkin' => CarbonImmutable::yesterday()->format('Y-m-d'),
            'checkout' => CarbonImmutable::today()->addDay()->format('Y-m-d'),
        ]);

        $this->assertNull($search->checkin);
        $this->assertNull($search->checkout);
        $this->assertTrue($search->errors->has('checkin'));
    }

    #[Test]
    public function it_rejects_a_checkout_on_or_before_check_in(): void
    {
        $day = CarbonImmutable::today()->addDays(5)->format('Y-m-d');

        $search = ApartmentSearch::fromQuery(['checkin' => $day, 'checkout' => $day]);

        $this->assertNotNull($search->checkin);
        $this->assertNull($search->checkout);
        $this->assertSame('Check-out must be after check-in.', $search->errors->first('checkout'));
    }

    #[Test]
    public function it_discards_unknown_locations_and_out_of_range_guest_counts(): void
    {
        $search = ApartmentSearch::fromQuery(['location' => 'paris', 'guests' => '99', 'ignored' => 'x']);

        $this->assertNull($search->location);
        $this->assertNull($search->guests);
        $this->assertFalse($search->isFiltered());
        $this->assertTrue($search->errors->has('location'));
    }

    #[Test]
    public function empty_values_are_treated_as_absent(): void
    {
        $search = ApartmentSearch::fromQuery(['location' => '', 'checkin' => '', 'guests' => '']);

        $this->assertTrue($search->errors->isEmpty());
        $this->assertSame([], $search->toQuery());
    }
}
