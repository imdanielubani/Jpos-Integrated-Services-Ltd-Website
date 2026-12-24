<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Branding\Contrast;
use App\Models\SettingRevision;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class BrandingAdminTest extends TestCase
{
    /** @return array<string, string> */
    private function form(array $overrides = []): array
    {
        return ['ink' => '#101820', 'cream' => '#f6f2ea', 'brass' => '#c9a25a', 'brass_dark' => '#7d5f24', 'display_font' => 'georgia', 'body_font' => 'inter', ...$overrides];
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));
    }

    #[Test]
    public function contrast_matches_the_wcag_formula(): void
    {
        $this->assertSame(21.0, Contrast::ratio('#000000', '#ffffff'));
        $this->assertNull(Contrast::ratio('red', '#ffffff'));
    }

    #[Test]
    public function unreadable_colours_are_refused(): void
    {
        $this->put('/team-desk/content/branding', $this->form(['cream' => '#30363c']))->assertSessionHasErrors(['ink', 'cream']);
        $this->put('/team-desk/content/branding', $this->form(['ink' => 'red']))->assertSessionHasErrors('ink');
    }

    #[Test]
    public function a_draft_is_private_until_published_and_can_be_restored(): void
    {
        $this->put('/team-desk/content/branding', $this->form())->assertSessionHasNoErrors();
        $this->get('/')->assertDontSee('--color-ink: #101820', false);

        // Previewing shows the draft to this editor only.
        $this->post('/team-desk/content/branding/preview')->assertRedirect('/');
        $this->get('/')->assertSee('--color-ink: #101820', false)->assertSee('previewing draft branding');

        $this->post('/team-desk/content/branding/publish')->assertRedirect();
        $this->get('/')->assertSee('--color-ink: #101820', false)->assertSee('--font-display: Georgia', false);

        $first = SettingRevision::where('group', 'branding')->latest('id')->firstOrFail();
        $this->put('/team-desk/content/branding', $this->form(['ink' => '#0b0f14']));
        $this->post('/team-desk/content/branding/publish');
        $this->get('/')->assertSee('--color-ink: #0b0f14', false);

        $this->post("/team-desk/content/branding/restore/{$first->id}")->assertRedirect();
        $this->post('/team-desk/content/branding/publish');
        $this->get('/')->assertSee('--color-ink: #101820', false);
    }

    #[Test]
    public function the_standard_look_prints_no_overrides(): void
    {
        $this->get('/')->assertDontSee(':root{', false);
    }

    #[Test]
    public function content_editors_cannot_change_branding(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Content Editor'));
        $this->get('/team-desk/content/branding')->assertForbidden();
    }
}
