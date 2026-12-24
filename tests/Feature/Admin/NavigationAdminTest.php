<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\NavigationItem;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class NavigationAdminTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create()->assignRole('Content Editor'));
    }

    private function item(string $menu, string $label): NavigationItem
    {
        return NavigationItem::where('menu', $menu)->where('label', $label)->firstOrFail();
    }

    #[Test]
    public function renaming_and_hiding_links_changes_the_header_and_footer(): void
    {
        $about = $this->item('main', 'About');
        $this->put("/team-desk/content/navigation/{$about->id}", ['label' => 'Our story', 'route_name' => 'about'])->assertRedirect();

        $faq = $this->item('footer', 'FAQ');
        $this->post("/team-desk/content/navigation/{$faq->id}/visibility")->assertRedirect();

        $this->get('/')->assertSee('Our story')->assertDontSee('>FAQ</a>', false);
    }

    #[Test]
    public function new_links_must_be_a_page_a_path_or_an_https_address(): void
    {
        $company = NavigationItem::where('menu', 'footer')->where('group_key', 'company')->firstOrFail();

        foreach (['javascript:alert(1)', '//evil.test', 'http://plain.test'] as $bad) {
            $this->post('/team-desk/content/navigation', ['parent_id' => $company->id, 'label' => 'Bad', 'url' => $bad])->assertSessionHasErrors('url');
        }

        $this->post('/team-desk/content/navigation', ['parent_id' => $company->id, 'label' => 'Careers at Jpos', 'url' => '/contact?topic=careers'])
            ->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Careers at Jpos')->assertSee('href="/contact?topic=careers"', false);
    }

    #[Test]
    public function moving_a_link_changes_its_position(): void
    {
        $contact = $this->item('main', 'Contact us');
        $this->post("/team-desk/content/navigation/{$contact->id}/move", ['direction' => 'up'])->assertRedirect();

        $order = NavigationItem::where('menu', 'main')->whereNull('parent_id')->orderBy('sort_order')->pluck('label')->all();
        $this->assertSame(['Apartments', 'Spirits', 'Real Estate', 'Contact us', 'About'], $order);
    }

    #[Test]
    public function main_sections_can_be_hidden_but_not_deleted(): void
    {
        $this->delete('/team-desk/content/navigation/'.$this->item('main', 'Spirits')->id)->assertStatus(422);
    }
}
