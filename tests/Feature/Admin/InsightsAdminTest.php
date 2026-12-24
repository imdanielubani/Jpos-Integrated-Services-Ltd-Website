<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\Post;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class InsightsAdminTest extends TestCase
{
    /** @return array<string, string> */
    private function article(array $overrides = []): array
    {
        return [
            'title' => 'Choosing a venue spirits list', 'excerpt' => 'How to keep a list short and strong.', 'category' => 'Trade',
            'status' => 'published', 'published_at' => now()->format('Y-m-d'),
            'body' => "Start with what guests order.\n\n## Cover each category\n- A cognac\n- A tequila\n\n<b>Not bold</b>",
            ...$overrides,
        ];
    }

    #[Test]
    public function a_published_article_appears_with_its_text_escaped(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Content Editor'));

        $this->post('/team-desk/content/insights', $this->article())->assertRedirect()->assertSessionHasNoErrors();

        $post = Post::where('slug', 'choosing-a-venue-spirits-list')->firstOrFail();
        $this->assertSame(['h2' => 'Cover each category'], $post->body[1]);
        $this->get('/insights')->assertSee('Choosing a venue spirits list');
        $this->get('/insights/choosing-a-venue-spirits-list')->assertOk()->assertSee('A tequila')
            ->assertSee('&lt;b&gt;Not bold&lt;/b&gt;', false)->assertDontSee('<b>Not bold</b>', false);
    }

    #[Test]
    public function scheduled_and_draft_articles_wait_but_can_be_previewed(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Content Editor'));
        $this->post('/team-desk/content/insights', $this->article(['published_at' => now()->addWeek()->format('Y-m-d')]));
        $post = Post::where('slug', 'choosing-a-venue-spirits-list')->firstOrFail();

        $this->get('/insights/choosing-a-venue-spirits-list')->assertNotFound();
        $this->get("/team-desk/content/insights/{$post->id}/preview")->assertOk()
            ->assertSee('Preview of the saved article')->assertSee('noindex', false);
    }

    #[Test]
    public function previews_are_private(): void
    {
        $post = Post::firstOrFail();

        $this->get("/team-desk/content/insights/{$post->id}/preview")->assertRedirect();
    }
}
