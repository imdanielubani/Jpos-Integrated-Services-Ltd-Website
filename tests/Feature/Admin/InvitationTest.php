<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Notifications\AdministratorInvitation;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class InvitationTest extends TestCase
{
    #[Test]
    public function the_command_invites_an_administrator_by_email(): void
    {
        Notification::fake();

        $this->artisan('jpos:invite-admin', ['email' => 'Owner@Example.test', 'name' => 'Ada Owner'])
            ->expectsOutputToContain('Invitation sent to owner@example.test as Super Admin.')
            ->assertSuccessful();

        $user = User::where('email', 'owner@example.test')->firstOrFail();
        $this->assertTrue($user->isSuperAdmin());
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, AdministratorInvitation::class);
    }

    #[Test]
    public function accepting_the_invitation_sets_the_password_and_verifies_the_email(): void
    {
        Notification::fake();
        $this->artisan('jpos:invite-admin', ['email' => 'ed@example.test', 'name' => 'Ed Itor', '--role' => 'Content Editor']);
        $user = User::where('email', 'ed@example.test')->firstOrFail();

        $url = null;
        Notification::assertSentTo($user, AdministratorInvitation::class, function (AdministratorInvitation $note) use ($user, &$url): bool {
            $url = $note->toMail($user)->values['link'];

            return true;
        });

        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
        $token = basename((string) parse_url($url, PHP_URL_PATH));

        $this->get($url)->assertOk()->assertSee('Choose a');
        $this->post('/team-desk/reset-password', [
            'token' => $token, 'email' => $query['email'], 'password' => 'A-strong-pass-42', 'password_confirmation' => 'A-strong-pass-42',
        ])->assertRedirect('/team-desk/login');

        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->post('/team-desk/login', ['email' => 'ed@example.test', 'password' => 'A-strong-pass-42'])->assertRedirect('/team-desk');
    }

    #[Test]
    public function weak_passwords_are_refused(): void
    {
        $user = User::factory()->create();
        $token = app('auth.password.broker')->createToken($user);

        $this->post('/team-desk/reset-password', [
            'token' => $token, 'email' => $user->email, 'password' => 'password', 'password_confirmation' => 'password',
        ])->assertSessionHasErrors('password');
    }

    #[Test]
    public function unknown_roles_and_duplicate_emails_are_rejected(): void
    {
        $this->artisan('jpos:invite-admin', ['email' => 'a@example.test', 'name' => 'A', '--role' => 'Owner'])->assertFailed();

        User::factory()->create(['email' => 'b@example.test']);
        $this->artisan('jpos:invite-admin', ['email' => 'b@example.test', 'name' => 'B'])->assertFailed();
    }
}
