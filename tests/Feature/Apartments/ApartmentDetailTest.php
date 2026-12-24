<?php

declare(strict_types=1);

namespace Tests\Feature\Apartments;

use App\Content\ApartmentRepository;
use App\Content\ContentCache;
use App\Models\Apartment;
use App\Support\ResponsiveImage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ApartmentDetailTest extends TestCase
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
    public function it_shows_the_apartment_with_gallery_amenities_rules_and_stay_panel(): void
    {
        $this->blockDuplex();

        $this->get(route('apartments.show', 'two-bedroom-duplex-abuja'))
            ->assertOk()
            ->assertSee('<h1 id="apartment-title"', false)
            ->assertSee('View all 6 photos')
            ->assertSee('What this home offers')
            ->assertSee('House rules')
            ->assertSee('₦165,000')
            ->assertSee('Nights already booked')
            ->assertSee('Book on WhatsApp')
            ->assertSee('https://wa.me/', false)
            ->assertDontSee('Check availability')
            ->assertSee('You may also like');
    }

    #[Test]
    public function old_booking_links_lead_back_to_the_apartment(): void
    {
        foreach (['book', 'book/review', 'book/status'] as $step) {
            $this->get("/apartments/two-bedroom-duplex-abuja/{$step}")
                ->assertStatus(301)
                ->assertRedirect(route('apartments.show', 'two-bedroom-duplex-abuja'));
        }
    }

    #[Test]
    public function the_home_and_apartments_pages_have_no_date_search(): void
    {
        foreach (['/', '/apartments'] as $url) {
            $this->get($url)->assertOk()
                ->assertDontSee('name="checkin"', false)
                ->assertDontSee('name="checkout"', false);
        }

        $this->get('/')->assertSee('Book on WhatsApp');
    }

    #[Test]
    public function unverified_apartments_publish_no_listing_schema(): void
    {
        $this->get(route('apartments.show', 'one-bedroom-suite-abuja'))
            ->assertOk()
            ->assertDontSee('"@type":"Accommodation"', false)
            ->assertSee('BreadcrumbList', false);
    }

    #[Test]
    public function unknown_apartments_return_not_found(): void
    {
        $this->get(route('apartments.show', 'not-a-real-home'))->assertNotFound();
    }

    #[Test]
    public function every_apartment_photo_exists(): void
    {
        foreach (app(ApartmentRepository::class)->all() as $apartment) {
            foreach ($apartment->photos as $photo) {
                $file = public_path(parse_url(ResponsiveImage::make($photo['src'])->url(), PHP_URL_PATH));
                $this->assertFileExists($file, "Missing photo {$photo['src']} for {$apartment->slug}");
            }
        }
    }
}
