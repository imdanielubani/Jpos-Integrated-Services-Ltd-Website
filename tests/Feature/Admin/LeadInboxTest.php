<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LeadInboxTest extends TestCase
{
    private function lead(string $category, array $extra = []): Lead
    {
        return Lead::create(['category' => $category, 'name' => 'Visitor', 'email' => 'v@example.test', ...$extra]);
    }

    private function as(string $role): User
    {
        $user = User::factory()->create()->assignRole($role);
        $this->actingAs($user);

        return $user;
    }

    #[Test]
    public function managers_see_only_their_division_and_general_messages(): void
    {
        $spirits = $this->lead('quote', ['name' => 'Spirits Buyer']);
        $property = $this->lead('property_enquiry', ['name' => 'House Hunter']);
        $general = $this->lead('contact', ['name' => 'General Person']);

        $this->as('Spirits Manager');

        $this->get('/team-desk/leads')->assertOk()->assertSee('Spirits Buyer')->assertSee('General Person')->assertDontSee('House Hunter');
        $this->get("/team-desk/leads/{$property->id}")->assertNotFound();
        $this->get("/team-desk/leads/{$spirits->id}")->assertOk()->assertSee($spirits->reference);
    }

    #[Test]
    public function content_editors_cannot_open_the_inbox(): void
    {
        $this->as('Content Editor');

        $this->get('/team-desk/leads')->assertForbidden();
    }

    #[Test]
    public function the_inbox_filters_by_search_and_status(): void
    {
        $this->lead('contact', ['name' => 'Alpha Person', 'status' => 'contacted']);
        $this->lead('contact', ['name' => 'Beta Person']);
        $this->as('Super Admin');

        $this->get('/team-desk/leads?q=Alpha')->assertSee('Alpha Person')->assertDontSee('Beta Person');
        $this->get('/team-desk/leads?status=new')->assertSee('Beta Person')->assertDontSee('Alpha Person');
    }

    #[Test]
    public function updating_a_lead_records_the_change_in_notes_and_the_audit_trail(): void
    {
        $lead = $this->lead('contact');
        $user = $this->as('Super Admin');

        $this->put("/team-desk/leads/{$lead->id}", ['status' => 'contacted', 'assigned_to' => $user->id, 'note' => 'Called back.'])
            ->assertRedirect()->assertSessionHas('success');

        $lead->refresh();
        $this->assertSame('contacted', $lead->status);
        $this->assertSame($user->id, $lead->assigned_to);
        $this->assertNotNull($lead->first_contacted_at);
        $this->assertStringContainsString('from New to Contacted. Called back.', $lead->notes()->first()->body);

        $audit = AuditLog::where('action', 'updated')->where('auditable_id', $lead->id)->firstOrFail();
        $this->assertSame(['status' => 'new', 'assigned_to' => null, 'first_contacted_at' => null], $audit->old_values);
    }

    #[Test]
    public function notes_can_be_added_and_bad_statuses_are_refused(): void
    {
        $lead = $this->lead('contact');
        $this->as('Super Admin');

        $this->post("/team-desk/leads/{$lead->id}/notes", ['kind' => 'call', 'body' => 'Left a voicemail.'])->assertRedirect();
        $this->put("/team-desk/leads/{$lead->id}", ['status' => 'confirmed'])->assertSessionHasErrors('status');

        $this->assertSame('Left a voicemail.', $lead->notes()->first()->body);
    }

    #[Test]
    public function the_export_is_a_safe_csv_of_the_filtered_leads(): void
    {
        $this->lead('contact', ['name' => '=HYPERLINK("http://bad")', 'subject' => 'Hello']);
        $this->as('Super Admin');

        $response = $this->get('/team-desk/leads/export')->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $csv = $response->streamedContent();

        $this->assertStringContainsString('Reference,Received,Division', $csv);
        $this->assertStringContainsString("\"'=HYPERLINK(\"\"http://bad\"\")\"", $csv);
        $this->assertTrue(AuditLog::where('action', 'exported')->exists());
    }

    #[Test]
    public function managers_without_export_permission_cannot_export(): void
    {
        $this->as('Content Editor');

        $this->get('/team-desk/leads/export')->assertForbidden();
    }
}
