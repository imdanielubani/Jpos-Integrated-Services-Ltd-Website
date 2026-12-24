<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\Apartment;
use App\Models\AuditLog;
use App\Models\BookingEnquiry;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ApartmentAdminTest extends TestCase
{
    private function manager(): User
    {
        $user = User::factory()->create()->assignRole('Apartments Manager');
        $this->actingAs($user);

        return $user;
    }

    /** @return array<string, mixed> */
    private function form(array $overrides = []): array
    {
        return [
            'name' => 'Garden Studio', 'status' => 'published', 'city_key' => 'abuja', 'area' => 'Wuse 2',
            'summary' => 'A calm studio with a garden view.', 'description' => "First paragraph.\n\nSecond paragraph.",
            'bedrooms' => 1, 'bathrooms' => 1, 'max_guests' => 2, 'amenities' => "WiFi\nSmart TV\n", 'house_rules' => 'No smoking',
            'nightly_rate' => 90000, 'photos' => [['src' => 'apartments/kitchen-gloss', 'alt' => 'Kitchen']],
            ...$overrides,
        ];
    }

    #[Test]
    public function managers_can_create_an_apartment_that_appears_on_the_website(): void
    {
        $this->manager();

        $this->post('/team-desk/apartments', $this->form())->assertRedirect();

        $apartment = Apartment::where('slug', 'garden-studio')->firstOrFail();
        $this->assertSame(['First paragraph.', 'Second paragraph.'], $apartment->description);
        $this->assertSame(['WiFi', 'Smart TV'], $apartment->amenities);
        $this->assertSame('Abuja', $apartment->city);
        $this->assertSame(1, $apartment->images()->count());
        $this->assertTrue(AuditLog::where('action', 'created')->where('module', 'apartments')->exists());

        $this->get('/apartments')->assertSee('Garden Studio');
        $this->get('/apartments/garden-studio')->assertOk()->assertSee('A calm studio with a garden view.');
    }

    #[Test]
    public function drafts_stay_off_the_website(): void
    {
        $this->manager();
        $this->post('/team-desk/apartments', $this->form(['status' => 'draft']));

        $this->get('/apartments/garden-studio')->assertNotFound();
    }

    #[Test]
    public function edits_show_on_the_website_straight_away(): void
    {
        $this->manager();
        $apartment = Apartment::firstOrFail();
        $this->get("/apartments/{$apartment->slug}")->assertOk();

        $this->put("/team-desk/apartments/{$apartment->id}", $this->form(['name' => 'Renamed Duplex', 'slug' => $apartment->slug]))->assertRedirect()->assertSessionHasNoErrors();

        $this->get("/apartments/{$apartment->slug}")->assertSee('Renamed Duplex');
    }

    #[Test]
    public function photos_must_exist_and_have_descriptions(): void
    {
        $this->manager();

        $this->post('/team-desk/apartments', $this->form(['photos' => [['src' => 'media/9999', 'alt' => 'Gone'], ['src' => 'apartments/kitchen-gloss', 'alt' => '']]]))
            ->assertSessionHasErrors(['photos.0.src', 'photos.1.alt']);
    }

    #[Test]
    public function blocked_dates_show_as_unavailable(): void
    {
        $this->manager();
        $apartment = Apartment::firstOrFail();
        $from = now()->addDays(40)->format('Y-m-d');
        $to = now()->addDays(42)->format('Y-m-d');

        $this->post("/team-desk/apartments/{$apartment->id}/blocked-dates", ['starts_on' => $from, 'ends_on' => $to])->assertRedirect();

        $this->get("/apartments/{$apartment->slug}")->assertSee($from);
    }

    #[Test]
    public function only_holders_of_the_delete_permission_can_delete_and_restore(): void
    {
        $this->manager();
        $apartment = Apartment::firstOrFail();
        $this->delete("/team-desk/apartments/{$apartment->id}")->assertForbidden();

        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));
        $this->delete("/team-desk/apartments/{$apartment->id}")->assertRedirect();
        $this->assertSoftDeleted($apartment);
        $this->get("/apartments/{$apartment->slug}")->assertNotFound();

        $this->post("/team-desk/apartments/{$apartment->id}/restore")->assertRedirect();
        $this->assertSame('draft', $apartment->fresh()->status);
    }

    #[Test]
    public function other_divisions_cannot_manage_apartments(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Spirits Manager'));

        $this->get('/team-desk/apartments')->assertForbidden();
        $this->post('/team-desk/apartments', $this->form())->assertForbidden();
    }

    #[Test]
    public function confirming_a_booking_enquiry_can_block_its_nights(): void
    {
        $this->manager();
        $apartment = Apartment::firstOrFail();
        $enquiry = BookingEnquiry::create([
            'apartment_id' => $apartment->id, 'apartment_name' => $apartment->name,
            'checkin' => now()->addDays(20)->format('Y-m-d'), 'checkout' => now()->addDays(23)->format('Y-m-d'), 'nights' => 3,
        ]);

        $this->put("/team-desk/booking-enquiries/{$enquiry->id}", ['status' => 'confirmed', 'customer_name' => 'Guest', 'block_dates' => '1'])
            ->assertRedirect();

        $this->assertSame('confirmed', $enquiry->fresh()->status);
        $range = $apartment->blockedDates()->where('note', $enquiry->reference)->firstOrFail();
        $this->assertSame(now()->addDays(22)->format('Y-m-d'), $range->ends_on->format('Y-m-d'));
        $this->get('/team-desk/booking-enquiries')->assertOk()->assertSee($enquiry->reference);
    }
}
