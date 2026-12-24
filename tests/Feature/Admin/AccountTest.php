<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AccountTest extends TestCase
{
    private function signedIn(): User
    {
        $user = User::factory()->create()->assignRole('Content Editor');
        $this->actingAs($user);

        return $user;
    }

    #[Test]
    public function the_account_page_asks_for_the_password_again(): void
    {
        $this->signedIn();

        $this->get('/team-desk/account')->assertRedirect();
        $this->withSession(['auth.password_confirmed_at' => time()])->get('/team-desk/account')->assertOk()
            ->assertSee('Two step sign in')->assertSee('Set up two step sign in');
    }

    #[Test]
    public function people_can_update_their_own_profile(): void
    {
        $user = $this->signedIn();

        $this->withSession(['auth.password_confirmed_at' => time()])
            ->put('/team-desk/account', ['name' => 'New Name', 'job_title' => 'Editor'])->assertRedirect();

        $this->assertSame('New Name', $user->fresh()->name);
    }

    #[Test]
    public function when_required_two_step_sign_in_must_be_on_to_use_the_dashboard(): void
    {
        config(['jpos.admin.require_two_factor' => true]);
        $user = $this->signedIn();

        $this->get('/team-desk')->assertRedirect('/team-desk/account');

        $user->forceFill(['two_factor_secret' => encrypt('secret'), 'two_factor_confirmed_at' => now()])->save();
        $this->actingAs($user->fresh())->get('/team-desk')->assertOk();
    }
}
