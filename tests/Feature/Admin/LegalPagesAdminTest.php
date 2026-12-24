<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\AuditLog;
use App\Models\PageSection;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LegalPagesAdminTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Legal text is limited to Super Admins.
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));
    }

    #[Test]
    public function content_editors_cannot_change_legal_text(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Content Editor'));

        $this->get('/team-desk/content/legal/terms')->assertForbidden();
        $this->post('/team-desk/content/legal/terms/publish')->assertForbidden();
    }

    #[Test]
    public function legal_pages_fill_in_company_details_and_escape_typed_markup(): void
    {
        $this->get('/privacy-policy')->assertOk()
            ->assertSee(config('jpos.name'))
            ->assertSee('mailto:'.config('jpos.contact.email'), false)
            ->assertSee('<strong>Enquiry details</strong>', false);
    }

    #[Test]
    public function drafts_stay_private_until_published(): void
    {
        $section = PageSection::where('page', 'terms')->where('key', 'law')->firstOrFail();

        $this->put("/team-desk/content/legal/terms/sections/{$section->id}", ['heading' => 'Governing law', 'body' => 'Updated law text <i>here</i>.'])
            ->assertRedirect();

        $this->get('/terms')->assertDontSee('Updated law text');
        $this->get('/team-desk/content/legal/terms/preview')->assertOk()->assertSee('Updated law text &lt;i&gt;here&lt;/i&gt;.', false);

        $this->post('/team-desk/content/legal/terms/publish')->assertRedirect();

        $this->get('/terms')->assertSee('Updated law text')->assertSee(now()->format('j F Y'));
        $this->assertNull($section->fresh()->draft);
        $this->assertTrue(AuditLog::where('action', 'published')->where('module', 'legal')->exists());
    }

    #[Test]
    public function new_sections_appear_only_after_publishing(): void
    {
        $this->post('/team-desk/content/legal/privacy/sections', ['heading' => 'Contacting the regulator', 'body' => 'You may also write to the regulator.'])
            ->assertRedirect();
        $this->get('/privacy-policy')->assertDontSee('Contacting the regulator');

        $this->post('/team-desk/content/legal/privacy/publish');
        $this->get('/privacy-policy')->assertSee('Contacting the regulator');
    }

    #[Test]
    public function sections_cannot_be_edited_through_another_page(): void
    {
        $section = PageSection::where('page', 'terms')->firstOrFail();

        $this->put("/team-desk/content/legal/privacy/sections/{$section->id}", ['heading' => 'X', 'body' => 'Y'])->assertNotFound();
        $this->get('/team-desk/content/legal/cookies')->assertNotFound();
    }
}
