<?php

declare(strict_types=1);

namespace Tests\Feature\Leads;

use App\Models\Apartment;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TeamNotificationTest extends TestCase
{
    #[Test]
    public function new_enquiries_notify_only_the_team_for_that_division(): void
    {
        $apartments = User::factory()->create()->assignRole('Apartments Manager');
        $spirits = User::factory()->create()->assignRole('Spirits Manager');
        $owner = User::factory()->create()->assignRole('Super Admin');
        $editor = User::factory()->create()->assignRole('Content Editor');
        $inactive = User::factory()->create(['is_active' => false])->assignRole('Super Admin');

        $this->post(route('apartments.whatsapp', Apartment::first()->slug));

        $this->assertSame(1, $apartments->notifications()->count());
        $this->assertSame(1, $owner->notifications()->count());
        $this->assertSame(0, $spirits->notifications()->count());
        $this->assertSame(0, $editor->notifications()->count());
        $this->assertSame(0, $inactive->notifications()->count());
        $this->assertStringContainsString('JB-', $owner->notifications()->first()->data['body']);
    }

    #[Test]
    public function notifications_never_contain_contact_details(): void
    {
        $owner = User::factory()->create()->assignRole('Super Admin');

        $this->post(route('contact.store'), [
            'topic' => 'general', 'name' => 'Private Person', 'email' => 'private@example.test', 'phone' => '08012345678',
            'message' => 'Please call me back about something.', 'consent' => '1',
        ]);

        $data = json_encode($owner->notifications()->first()->data);
        $this->assertStringNotContainsString('private@example.test', $data);
        $this->assertStringNotContainsString('08012345678', $data);
    }
}
