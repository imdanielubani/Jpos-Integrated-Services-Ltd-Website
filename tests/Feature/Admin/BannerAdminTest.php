<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\Banner;
use App\Models\User;
use Illuminate\Support\Facades\Date;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class BannerAdminTest extends TestCase
{
    private function admin(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));
    }

    #[Test]
    public function a_promotion_strip_runs_only_inside_its_schedule(): void
    {
        $this->admin();
        $start = now()->timezone(config('jpos.admin.timezone'))->addDay();

        $this->post('/team-desk/content/banners', [
            'placement' => 'home_promo', 'title' => 'Festive long stay offer', 'description' => 'Ask about December stays.',
            'link_url' => '/apartments', 'is_enabled' => '1', 'starts_at' => $start->format('Y-m-d\TH:i'),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->get('/')->assertDontSee('Festive long stay offer');

        Date::setTestNow(now()->addDays(2));
        $this->get('/')->assertSee('Festive long stay offer')->assertSee('href="/apartments"', false);
    }

    #[Test]
    public function a_header_banner_replaces_the_page_photo(): void
    {
        $this->admin();

        $this->post('/team-desk/content/banners', ['placement' => 'faq_header', 'title' => 'FAQ photo', 'is_enabled' => '1'])
            ->assertSessionHasErrors('photos');

        $this->post('/team-desk/content/banners', [
            'placement' => 'faq_header', 'title' => 'FAQ photo', 'is_enabled' => '1',
            'photos' => [['src' => 'apartments/kitchen-gloss', 'alt' => 'Kitchen']],
        ])->assertSessionHasNoErrors();

        $this->get('/faq')->assertSee('kitchen-gloss')->assertDontSee('dining-nook');
        Banner::firstOrFail()->update(['is_enabled' => false]);
        $this->get('/faq')->assertSee('dining-nook');
    }

    #[Test]
    public function unsafe_links_and_content_editors_are_refused(): void
    {
        $this->admin();
        $this->post('/team-desk/content/banners', ['placement' => 'home_promo', 'title' => 'X', 'link_url' => 'javascript:alert(1)'])
            ->assertSessionHasErrors('link_url');

        $this->actingAs(User::factory()->create()->assignRole('Content Editor'));
        $this->get('/team-desk/content/banners')->assertForbidden();
    }
}
