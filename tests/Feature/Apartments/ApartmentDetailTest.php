<?php

declare(strict_types=1);

namespace Tests\Feature\Apartments;

use App\Content\ApartmentRepository;
use App\Support\ResponsiveImage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ApartmentDetailTest extends TestCase
{
    #[Test]
    public function it_shows_the_apartment_with_gallery_amenities_rules_and_stay_panel(): void
    {
        $this->get(route('apartments.show', 'two-bedroom-duplex-abuja'))
            ->assertOk()
            ->assertSee('<h1 id="apartment-title"', false)
            ->assertSee('View all 6 photos')
            ->assertSee('What this home offers')
            ->assertSee('House rules')
            ->assertSee('₦165,000')
            ->assertSee('Nights already booked')
            ->assertSee(route('apartments.book', 'two-bedroom-duplex-abuja'), false)
            ->assertSee('You may also like');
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
