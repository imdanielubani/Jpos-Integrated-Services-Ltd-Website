<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Content\ApartmentRepository;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class HomePageTest extends TestCase
{
    #[Test]
    public function it_shows_the_hero_search_and_divisions(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Serviced apartments,', 'curated for the way you stay.'])
            ->assertSee('action="'.route('apartments.index').'"', false)
            ->assertSee('name="checkin"', false)
            ->assertSee('videos/jpos-apartment-walkthrough.mp4', false)
            ->assertSee('name="guests"', false)
            ->assertSee(route('spirits.index'))
            ->assertSee(route('real-estate.index'));
    }

    #[Test]
    public function it_lists_three_featured_apartments_with_the_booking_incentive(): void
    {
        $featured = app(ApartmentRepository::class)->featured();

        $this->assertCount(3, $featured);

        $response = $this->get('/')->assertOk()
            ->assertSee(config('jpos.apartments.direct_booking_incentive'));

        foreach ($featured as $apartment) {
            $response->assertSee($apartment->name)->assertSee(route('apartments.show', $apartment->slug));
        }
    }

    #[Test]
    public function featured_apartments_show_rates_without_sample_labels(): void
    {
        $this->get('/')->assertOk()->assertSee('₦165,000')->assertDontSee('Sample listing');
    }

    #[Test]
    public function it_shows_the_property_services_and_list_your_property(): void
    {
        $response = $this->get('/')->assertOk()
            ->assertSee(route('real-estate.list'))
            ->assertSee('List your property');

        foreach (['sale', 'rent', 'land', 'commercial', 'off-plan'] as $type) {
            $response->assertSee(route('real-estate.listings', ['type' => $type]), false);
        }
    }

    #[Test]
    public function the_about_section_shows_instagram_until_verified_testimonials_exist(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Your comfort, our priority.')
            ->assertSee('Enstore Nigeria Limited')
            ->assertSee(route('about'))
            ->assertSee('Follow @jpos_apartments')
            ->assertDontSee('In their words');
    }
}
