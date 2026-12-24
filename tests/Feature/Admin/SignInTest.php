<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SignInTest extends TestCase
{
    private function admin(array $attributes = []): User
    {
        return User::factory()->create(['email' => 'ada@example.test', 'password' => 'Correct-Horse-9', ...$attributes])
            ->assignRole('Content Editor');
    }

    #[Test]
    public function the_sign_in_page_lives_only_at_the_private_address(): void
    {
        $this->get('/team-desk/login')
            ->assertOk()
            ->assertSee('Sign in')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');

        $this->get('/admin')->assertNotFound();
        $this->get('/admin/login')->assertNotFound();
        $this->get('/login')->assertNotFound();
    }

    #[Test]
    public function guests_are_sent_to_sign_in(): void
    {
        $this->get('/team-desk')->assertRedirect('/team-desk/login');
    }

    #[Test]
    public function an_active_administrator_can_sign_in(): void
    {
        $this->admin();

        $this->post('/team-desk/login', ['email' => 'ada@example.test', 'password' => 'Correct-Horse-9'])
            ->assertRedirect('/team-desk');

        $this->assertAuthenticated();
        $this->get('/team-desk')->assertOk()->assertSee('Overview');
    }

    #[Test]
    public function wrong_passwords_and_inactive_accounts_are_refused_with_the_same_message(): void
    {
        $this->admin(['is_active' => false]);

        $inactive = $this->post('/team-desk/login', ['email' => 'ada@example.test', 'password' => 'Correct-Horse-9']);
        $wrong = $this->post('/team-desk/login', ['email' => 'ada@example.test', 'password' => 'nope']);

        $this->assertGuest();
        $inactive->assertSessionHasErrors(['email' => trans('auth.failed')]);
        $wrong->assertSessionHasErrors(['email' => trans('auth.failed')]);
    }

    #[Test]
    public function a_deactivated_administrator_is_signed_out_on_the_next_request(): void
    {
        $user = $this->admin();
        $this->actingAs($user)->get('/team-desk')->assertOk();

        $user->update(['is_active' => false]);

        $this->get('/team-desk')->assertRedirect('/team-desk/login');
        $this->assertGuest();
    }

    #[Test]
    public function unverified_administrators_must_verify_their_email_first(): void
    {
        $user = $this->admin(['email_verified_at' => null]);

        $this->actingAs($user)->get('/team-desk')->assertRedirect('/team-desk/email/verify');
    }

    #[Test]
    public function sign_in_attempts_are_rate_limited(): void
    {
        $this->admin();

        foreach (range(1, 5) as $attempt) {
            $this->post('/team-desk/login', ['email' => 'ada@example.test', 'password' => 'wrong']);
        }

        $this->post('/team-desk/login', ['email' => 'ada@example.test', 'password' => 'Correct-Horse-9'])->assertStatus(429);
        $this->assertGuest();
    }

    #[Test]
    public function public_sign_up_does_not_exist(): void
    {
        $this->get('/team-desk/register')->assertNotFound();
        $this->post('/team-desk/register', ['email' => 'x@example.test'])->assertNotFound();
    }
}
