<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\Lead;
use App\Models\Property;
use App\Models\User;
use App\Notifications\NewEnquiry;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class NotificationsTest extends TestCase
{
    #[Test]
    public function a_new_enquiry_notifies_its_division_and_opens_the_lead(): void
    {
        $manager = User::factory()->create()->assignRole('Property Manager');
        $editor = User::factory()->create()->assignRole('Content Editor');
        $property = Property::create([
            'slug' => 'test-terrace', 'status' => 'published', 'verified' => true, 'type' => 'sale',
            'title' => 'Test Terrace', 'city_key' => 'abuja', 'city' => 'Abuja', 'area' => 'Testville',
            'summary' => 'A listing used only in tests.', 'description' => ['Test paragraph.'], 'features' => [], 'price' => 50000000, 'bedrooms' => 3, 'bathrooms' => 3,
        ]);

        $this->post("/real-estate/{$property->slug}/enquire", [
            'interest' => 'viewing', 'name' => 'Buyer', 'email' => 'buyer@example.test', 'phone' => '08000000000', 'consent' => '1',
        ]);

        $this->assertSame(1, $manager->unreadNotifications()->count());
        $this->assertSame(0, $editor->notifications()->count());

        $this->actingAs($manager);
        $this->get('/team-desk')->assertSee('Notifications, 1 unread');
        $notification = $manager->notifications()->firstOrFail();
        $this->get("/team-desk/notifications/{$notification->id}")->assertRedirect('/team-desk/leads/'.Lead::firstOrFail()->id);
        $this->assertNotNull($notification->fresh()->read_at);
    }

    #[Test]
    public function nobody_can_open_another_persons_notification(): void
    {
        $owner = User::factory()->create()->assignRole('Super Admin');
        $owner->notify(new NewEnquiry('Title', 'Body', 'admin.leads.show', 1, 'general'));
        $id = $owner->notifications()->firstOrFail()->id;

        $this->actingAs(User::factory()->create()->assignRole('Super Admin'))
            ->get("/team-desk/notifications/{$id}")->assertNotFound();
    }
}
