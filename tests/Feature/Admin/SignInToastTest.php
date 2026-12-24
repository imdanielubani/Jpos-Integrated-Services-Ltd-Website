<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SignInToastTest extends TestCase
{
    private function admin(string $name = 'Ada Obi'): User
    {
        return User::factory()->create(['name' => $name, 'email' => 'ada@example.test', 'password' => 'Correct-Horse-9'])
            ->assignRole('Content Editor');
    }

    #[Test]
    public function signing_in_shows_a_welcome_toast(): void
    {
        $this->admin();

        $this->post('/team-desk/login', ['email' => 'ada@example.test', 'password' => 'Correct-Horse-9'])
            ->assertRedirect('/team-desk')
            ->assertSessionHas('success', 'Welcome back, Ada.');

        $this->get('/team-desk')->assertOk()->assertSee('Welcome back, Ada.');
    }

    #[Test]
    public function signing_out_returns_to_the_sign_in_page_with_a_toast(): void
    {
        $this->actingAs($this->admin());

        $this->post('/team-desk/logout')
            ->assertRedirect('/team-desk/login')
            ->assertSessionHas('status', 'You have signed out.');

        $this->assertGuest();
        $this->get('/team-desk/login')->assertOk()->assertSee('You have signed out.');
    }

    #[Test]
    public function the_banner_shows_the_role(): void
    {
        $this->actingAs($this->admin());

        $this->get('/team-desk')->assertOk()->assertSee('Content Editor');
    }
}
