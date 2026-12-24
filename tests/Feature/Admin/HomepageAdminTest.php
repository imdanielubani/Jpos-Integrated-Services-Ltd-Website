<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\PageSection;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class HomepageAdminTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create()->assignRole('Content Editor'));
    }

    private function section(string $key): PageSection
    {
        return PageSection::where('page', 'home')->where('key', $key)->firstOrFail();
    }

    #[Test]
    public function heading_changes_wait_for_publishing(): void
    {
        $hero = $this->section('hero');

        $this->put("/team-desk/content/homepage/{$hero->id}", ['title' => 'Homes for every kind of stay.'])->assertRedirect();
        $this->get('/')->assertDontSee('Homes for every kind of stay.')->assertSee('curated for the way you stay.');
        $this->get('/team-desk/content/homepage/preview')->assertOk()->assertSee('Homes for every kind of stay.');

        $this->post('/team-desk/content/homepage/publish')->assertRedirect();
        $this->get('/')->assertSee('Homes for every kind of stay.')->assertSee('Serviced apartments,');
    }

    #[Test]
    public function sections_can_be_hidden_and_reordered(): void
    {
        $spirits = $this->section('spirits-band');
        $this->post("/team-desk/content/homepage/{$spirits->id}/visibility")->assertRedirect();
        $this->get('/')->assertDontSee('A portfolio poured with intent.');

        $about = $this->section('about');
        $divisions = $this->section('divisions');
        $order = PageSection::where('page', 'home')->where('key', '!=', 'hero')->orderBy('sort_order')->pluck('id')
            ->reject(fn ($id) => $id === $about->id)->prepend($about->id)->values()->all();
        $this->post('/team-desk/content/homepage/order', ['order' => $order])->assertRedirect();

        $page = $this->get('/')->getContent();
        $this->assertLessThan(strpos($page, 'id="divisions-title"'), strpos($page, 'id="about-title"'));
        $this->assertSame(1, $about->fresh()->sort_order);
        $this->assertGreaterThan(1, $divisions->fresh()->sort_order);
    }

    #[Test]
    public function the_hero_cannot_be_hidden(): void
    {
        $this->post('/team-desk/content/homepage/'.$this->section('hero')->id.'/visibility')->assertStatus(422);
    }
}
