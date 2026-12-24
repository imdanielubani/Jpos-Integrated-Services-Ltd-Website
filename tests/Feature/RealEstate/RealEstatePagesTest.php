<?php

declare(strict_types=1);

namespace Tests\Feature\RealEstate;

use App\Models\Lead;
use App\Models\Property;
use App\Models\PropertySubmission;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RealEstatePagesTest extends TestCase
{
    /** A published listing that exists only inside these tests. */
    private function withListing(bool $verified = true): Property
    {
        $property = Property::create([
            'slug' => 'test-terrace', 'status' => 'published', 'verified' => $verified, 'featured' => true, 'type' => 'sale',
            'title' => 'Test Terrace', 'city_key' => 'abuja', 'city' => 'Abuja', 'area' => 'Testville',
            'summary' => 'A listing used only in automated tests.', 'description' => ['Test paragraph.'],
            'price' => 50000000, 'bedrooms' => 3, 'bathrooms' => 3, 'features' => ['Test feature'],
        ]);
        $property->images()->create(['src' => 'real-estate/for-sale-abuja-tower', 'alt' => 'Test photo']);

        return $property;
    }

    #[Test]
    public function the_landing_page_shows_services_and_owner_routes(): void
    {
        $this->get(route('real-estate.index'))
            ->assertOk()
            ->assertSee('How we work')
            ->assertSee(route('real-estate.list'), false)
            ->assertSee(route('real-estate.listings', ['type' => 'land']), false);
    }

    #[Test]
    public function the_listings_page_is_honest_when_nothing_is_listed(): void
    {
        $this->get(route('real-estate.listings'))
            ->assertOk()
            ->assertSee('0 listings')
            ->assertSee('Our first listings are being prepared.')
            ->assertSee('wa.me', false);
    }

    #[Test]
    public function listings_filter_by_type(): void
    {
        $this->withListing();

        $this->get(route('real-estate.listings'))->assertSee('Test Terrace');
        $this->get(route('real-estate.listings', ['type' => 'rent']))->assertDontSee('Test Terrace')->assertSee('Nothing listed matches');
    }

    #[Test]
    public function a_verified_listing_has_details_schema_and_an_enquiry_form(): void
    {
        $this->withListing();

        $this->get(route('real-estate.show', 'test-terrace'))
            ->assertOk()
            ->assertSee('₦50,000,000')
            ->assertSee('Enquire about this property')
            ->assertSee('RealEstateListing', false);
    }

    #[Test]
    public function an_unverified_listing_publishes_no_schema(): void
    {
        $this->withListing(verified: false);

        $this->get(route('real-estate.show', 'test-terrace'))->assertOk()->assertDontSee('RealEstateListing', false);
    }

    #[Test]
    public function a_valid_enquiry_is_saved_against_the_listing(): void
    {
        $property = $this->withListing();

        $this->followingRedirects()->post(route('real-estate.enquire', 'test-terrace'), [
            'interest' => 'viewing', 'name' => 'Test Buyer', 'email' => 'buyer@example.com', 'phone' => '08000000000', 'consent' => '1',
        ])->assertOk()->assertSee('has reached our team')->assertSee('Arrange a viewing');

        $lead = Lead::firstOrFail();
        $this->assertSame('real_estate', $lead->division);
        $this->assertTrue($lead->subjectRecord->is($property));
    }

    #[Test]
    public function the_list_your_property_form_validates_and_saves_a_submission(): void
    {
        $this->post(route('real-estate.list.store'), ['description' => 'short'])
            ->assertSessionHasErrors(['name', 'email', 'phone', 'relationship', 'type', 'city', 'area', 'description', 'consent']);

        $this->followingRedirects()->post(route('real-estate.list.store'), [
            'name' => 'Test Owner', 'email' => 'owner@example.com', 'phone' => '08000000000', 'relationship' => 'owner',
            'type' => 'land', 'city' => 'Abuja', 'area' => 'Testville', 'description' => 'A test plot description that is long enough.', 'consent' => '1',
        ])->assertOk()->assertSee('has reached our team')->assertSee('Testville, Abuja');

        $submission = PropertySubmission::firstOrFail();
        $this->assertSame('Testville, Abuja', $submission->location);
        $this->assertSame('new', $submission->fresh()->status);
    }

    #[Test]
    public function unknown_listings_return_not_found(): void
    {
        $this->get(route('real-estate.show', 'missing'))->assertNotFound();
    }
}
