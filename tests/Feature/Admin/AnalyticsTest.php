<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\Lead;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AnalyticsTest extends TestCase
{
    private function lead(string $division, string $category, string $status, ?int $repliedAfterMinutes = null): Lead
    {
        $lead = Lead::create([
            'division' => $division, 'category' => $category, 'status' => $status, 'name' => 'Visitor',
            'email' => 'v@example.test', 'source_page' => 'http://localhost/contact?x=1',
        ]);
        $lead->forceFill(['first_contacted_at' => $repliedAfterMinutes === null ? null : $lead->created_at->addMinutes($repliedAfterMinutes)])->save();

        return $lead;
    }

    #[Test]
    public function figures_come_from_received_enquiries(): void
    {
        $this->lead('general', 'contact', 'converted', 90);
        $this->lead('general', 'contact', 'contacted', 30);
        $this->lead('real_estate', 'property_enquiry', 'new');
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));

        $this->get('/team-desk/analytics')->assertOk()
            ->assertSeeInOrder(['Enquiries', '3'])
            ->assertSee('33.3%')
            ->assertSee('1 h')          // median of 30 and 90 minutes
            ->assertSee('/contact');
    }

    #[Test]
    public function managers_only_see_their_own_division(): void
    {
        $this->lead('spirits', 'quote', 'new');
        $this->lead('real_estate', 'property_enquiry', 'new');
        $this->actingAs(User::factory()->create()->assignRole('Property Manager'));

        $this->get('/team-desk/analytics')->assertOk()->assertSee('Property enquiry')->assertDontSee('Spirits quotation');
    }

    #[Test]
    public function an_empty_period_says_there_is_no_data(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));

        $this->get('/team-desk/analytics')->assertOk()->assertSee('No data')->assertDontSee('NaN');
    }
}
