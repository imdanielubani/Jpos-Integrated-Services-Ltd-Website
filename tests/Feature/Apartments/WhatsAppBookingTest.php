<?php

declare(strict_types=1);

namespace Tests\Feature\Apartments;

use App\Models\Apartment;
use App\Models\BookingEnquiry;
use App\Settings\Settings;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class WhatsAppBookingTest extends TestCase
{
    #[Test]
    public function a_whatsapp_tap_is_recorded_as_a_new_enquiry_and_never_as_confirmed(): void
    {
        $apartment = Apartment::firstOrFail();
        $checkin = now()->addDays(10)->format('Y-m-d');
        $checkout = now()->addDays(13)->format('Y-m-d');

        $this->post(route('apartments.whatsapp', $apartment->slug), ['checkin' => $checkin, 'checkout' => $checkout, 'guests' => 2])
            ->assertNoContent();

        $enquiry = BookingEnquiry::firstOrFail();
        $this->assertSame('new', $enquiry->status);
        $this->assertSame(3, $enquiry->nights);
        $this->assertSame($apartment->name, $enquiry->apartment_name);
        $this->assertNotNull($enquiry->whatsapp_opened_at);
        $this->assertMatchesRegularExpression('/^JB-/', $enquiry->reference);
    }

    #[Test]
    public function repeat_taps_for_the_same_apartment_update_one_enquiry(): void
    {
        $apartment = Apartment::firstOrFail();

        $this->post(route('apartments.whatsapp', $apartment->slug), ['guests' => 2]);
        $this->post(route('apartments.whatsapp', $apartment->slug), ['guests' => 3]);

        $this->assertSame(1, BookingEnquiry::count());
        $this->assertSame(3, BookingEnquiry::first()->guests);
    }

    #[Test]
    public function taps_without_dates_are_still_recorded(): void
    {
        $this->post(route('apartments.whatsapp', Apartment::first()->slug))->assertNoContent();

        $this->assertNull(BookingEnquiry::first()->checkin);
    }

    #[Test]
    public function invalid_dates_and_unpublished_apartments_are_refused(): void
    {
        $apartment = Apartment::firstOrFail();

        $this->postJson(route('apartments.whatsapp', $apartment->slug), ['checkin' => '2001-01-01', 'checkout' => '2001-01-03'])
            ->assertUnprocessable();

        $apartment->update(['status' => 'draft']);
        $this->post(route('apartments.whatsapp', $apartment->slug))->assertNotFound();
        $this->assertSame(0, BookingEnquiry::count());
    }

    #[Test]
    public function the_booking_message_follows_the_dashboard_setting(): void
    {
        app(Settings::class)->save('whatsapp', ['whatsapp.booking_message' => 'Good day, is the {apartment} free{stay}? We are {guests}.{question}']);
        $apartment = Apartment::firstOrFail();

        $this->get(route('apartments.show', $apartment->slug))
            ->assertOk()
            ->assertSee(rawurlencode("Good day, is the {$apartment->name} free? We are 2 guests. Which dates are available?"), false)
            // The tracking address sits inside the escaped JSON of the booking panel.
            ->assertSee("{$apartment->slug}\\\\\\/whatsapp", false);
    }
}
