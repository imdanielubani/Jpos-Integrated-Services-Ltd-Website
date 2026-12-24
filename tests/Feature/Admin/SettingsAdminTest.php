<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\AuditLog;
use App\Models\SettingRevision;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SettingsAdminTest extends TestCase
{
    private function contact(array $overrides = []): array
    {
        return [
            'contact__phone_primary' => '+234 707 886 5198', 'contact__email' => 'hello@example.test', 'contact__city' => 'Abuja',
            ...$overrides,
        ];
    }

    #[Test]
    public function saved_contact_details_appear_across_the_website(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));

        $this->put('/team-desk/settings/contact', $this->contact(['contact__hours' => 'Every day, 8am to 8pm']))
            ->assertRedirect()->assertSessionHasNoErrors();

        $this->get('/contact')->assertSee('hello@example.test')->assertSee('Every day, 8am to 8pm');
        $this->assertTrue(AuditLog::where('module', 'settings')->exists());
    }

    #[Test]
    public function invalid_values_are_refused(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));

        $this->put('/team-desk/settings/contact', $this->contact(['contact__email' => 'not an email']))->assertSessionHasErrors('contact__email');
        $this->put('/team-desk/settings/whatsapp', ['whatsapp__number' => '+234 70', 'whatsapp__greeting' => 'Hi', 'whatsapp__booking_message' => 'No placeholder'])
            ->assertSessionHasErrors(['whatsapp__number', 'whatsapp__booking_message']);
    }

    #[Test]
    public function an_earlier_version_can_be_restored(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));
        $this->put('/team-desk/settings/contact', $this->contact(['contact__city' => 'Lagos']));
        $first = SettingRevision::where('group', 'contact')->latest('id')->firstOrFail();
        $this->put('/team-desk/settings/contact', $this->contact(['contact__city' => 'Benin City']));

        $this->post("/team-desk/settings/contact/restore/{$first->id}")->assertRedirect();

        $this->assertSame('Lagos', config('jpos.contact.city'));
    }

    #[Test]
    public function each_group_needs_its_own_permission(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Apartments Manager'));

        $this->get('/team-desk/settings/whatsapp')->assertOk();
        $this->get('/team-desk/settings/contact')->assertForbidden();
        $this->get('/team-desk/settings/mail-passwords')->assertNotFound();
        $this->get('/team-desk/settings/team')->assertForbidden();
    }
}
