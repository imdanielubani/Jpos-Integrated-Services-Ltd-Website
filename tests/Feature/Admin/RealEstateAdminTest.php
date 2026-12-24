<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\Lead;
use App\Models\Property;
use App\Models\PropertySubmission;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RealEstateAdminTest extends TestCase
{
    private function manager(): User
    {
        $user = User::factory()->create()->assignRole('Property Manager');
        $this->actingAs($user);

        return $user;
    }

    /** @return array<string, mixed> */
    private function form(array $overrides = []): array
    {
        return [
            'title' => 'Four Bedroom Terrace', 'type' => 'sale', 'status' => 'published', 'city_key' => 'abuja', 'area' => 'Guzape',
            'summary' => 'A terrace near the hills.', 'description' => "Paragraph one.\n\nParagraph two.", 'price' => 250000000,
            'bedrooms' => 4, 'features' => "Boys quarters\nGenerator house", 'photos' => [['src' => 'apartments/kitchen-gloss', 'alt' => 'Kitchen']],
            ...$overrides,
        ];
    }

    #[Test]
    public function a_published_listing_appears_on_the_website(): void
    {
        $this->manager();

        $this->post('/team-desk/real-estate/listings', $this->form())->assertRedirect()->assertSessionHasNoErrors();

        $property = Property::where('slug', 'four-bedroom-terrace')->firstOrFail();
        $this->assertSame(['Boys quarters', 'Generator house'], $property->features);
        $this->get('/real-estate/listings')->assertSee('Four Bedroom Terrace');
        $this->get('/real-estate/four-bedroom-terrace')->assertOk()->assertSee('A terrace near the hills.');
    }

    #[Test]
    public function drafts_and_deleted_listings_stay_off_the_website(): void
    {
        $this->manager();
        $this->post('/team-desk/real-estate/listings', $this->form(['status' => 'draft']));
        $this->get('/real-estate/four-bedroom-terrace')->assertNotFound();

        $property = Property::where('slug', 'four-bedroom-terrace')->firstOrFail();
        $this->delete("/team-desk/real-estate/listings/{$property->id}")->assertForbidden();
    }

    #[Test]
    public function a_submission_becomes_a_draft_listing_and_closes_its_lead(): void
    {
        $user = $this->manager();
        $lead = Lead::create(['category' => 'property_submission', 'name' => 'Owner', 'email' => 'o@example.test']);
        $submission = PropertySubmission::create([
            'lead_id' => $lead->id, 'owner_name' => 'Owner', 'email' => 'o@example.test', 'phone' => '08000000000',
            'relationship' => 'owner', 'listing_type' => 'rent', 'location' => 'Maitama, Abuja', 'asking_price' => 9000000,
            'bedrooms' => 3, 'description' => 'Three bedroom flat with parking.', 'details' => ['city' => 'Abuja', 'area' => 'Maitama'],
        ]);

        $this->get("/team-desk/real-estate/submissions/{$submission->id}")->assertOk()->assertSee('Three bedroom flat with parking.');
        $this->post("/team-desk/real-estate/submissions/{$submission->id}/convert")->assertRedirect();

        $submission->refresh();
        $this->assertSame('converted', $submission->status);
        $this->assertSame($user->id, $submission->decided_by);
        $property = $submission->property;
        $this->assertSame('draft', $property->status);
        $this->assertSame('rent', $property->type);
        $this->assertSame(9000000, $property->price);
        $this->assertSame('converted', $lead->fresh()->status);
        $this->get("/real-estate/{$property->slug}")->assertNotFound();
    }

    #[Test]
    public function asking_for_more_information_needs_a_note(): void
    {
        $this->manager();
        $submission = PropertySubmission::create([
            'owner_name' => 'Owner', 'email' => 'o@example.test', 'phone' => '0800', 'listing_type' => 'land', 'location' => 'Lekki',
        ]);

        $this->post("/team-desk/real-estate/submissions/{$submission->id}/review", ['status' => 'info_requested'])->assertSessionHasErrors('decision_note');
        $this->post("/team-desk/real-estate/submissions/{$submission->id}/review", ['status' => 'info_requested', 'decision_note' => 'Send the survey plan.'])->assertRedirect();
        $this->assertSame('info_requested', $submission->fresh()->status);
    }

    #[Test]
    public function content_editors_cannot_manage_listings(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Content Editor'));

        $this->get('/team-desk/real-estate/listings')->assertForbidden();
        $this->get('/team-desk/real-estate/submissions')->assertForbidden();
    }
}
