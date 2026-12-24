<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Password;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/** Every password box in the dashboard can show and hide what was typed. */
final class PasswordToggleTest extends TestCase
{
    #[Test]
    public function the_sign_in_page_has_a_show_password_button(): void
    {
        $this->get(route('login'))->assertOk()
            ->assertSee('aria-label="Show password"', false)
            ->assertSee('aria-controls="f-password"', false)
            ->assertSee('type="password"', false);   // still a password box until asked
    }

    #[Test]
    public function the_reset_and_confirm_pages_have_one_per_box(): void
    {
        $user = User::factory()->create()->assignRole('Content Editor');
        $token = Password::createToken($user);

        $reset = $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))->assertOk()->getContent();
        $this->assertSame(2, substr_count($reset, 'aria-label="Show password"'));

        $this->actingAs($user)->get(route('password.confirm'))->assertOk()->assertSee('aria-label="Show password"', false);
    }

    #[Test]
    public function the_account_page_has_one_for_each_password_box(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Content Editor'))
            ->withSession(['auth.password_confirmed_at' => time()]);

        $page = $this->get('/team-desk/account')->assertOk()->getContent();
        $this->assertSame(3, substr_count($page, 'aria-label="Show password"'));
    }
}
