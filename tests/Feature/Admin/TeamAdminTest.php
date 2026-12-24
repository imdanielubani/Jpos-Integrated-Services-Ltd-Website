<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Notifications\AdministratorInvitation;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TeamAdminTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // These screens ask for the password again; treat it as just confirmed.
        $this->withSession(['auth.password_confirmed_at' => time()]);
    }

    #[Test]
    public function invitations_create_an_account_and_email_a_link(): void
    {
        Notification::fake();
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));

        $this->post('/team-desk/settings/team', ['name' => 'Ada Obi', 'email' => 'Ada@Example.test', 'role' => 'Content Editor'])
            ->assertRedirect()->assertSessionHasNoErrors();

        $user = User::where('email', 'ada@example.test')->firstOrFail();
        $this->assertTrue($user->hasRole('Content Editor'));
        Notification::assertSentTo($user, AdministratorInvitation::class);
    }

    #[Test]
    public function the_team_and_roles_pages_open(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));

        $this->get('/team-desk/settings/team')->assertOk()->assertSee('Invite someone');
        $this->get('/team-desk/settings/roles')->assertOk()->assertSee('Create a role');
    }

    #[Test]
    public function deactivated_people_are_signed_out_on_their_next_request(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));
        $editor = User::factory()->create()->assignRole('Content Editor');

        $this->post("/team-desk/settings/team/{$editor->id}/deactivate")->assertRedirect();

        $this->assertFalse($editor->fresh()->is_active);
        $this->actingAs($editor->fresh())->get('/team-desk')->assertRedirect();
    }

    #[Test]
    public function the_last_super_admin_cannot_be_removed_or_demoted(): void
    {
        $only = User::factory()->create()->assignRole('Super Admin');
        $this->actingAs($only);

        $this->post("/team-desk/settings/team/{$only->id}/deactivate")->assertStatus(422);
        $this->put("/team-desk/settings/team/{$only->id}", ['role' => 'Content Editor'])->assertForbidden();   // nobody changes their own access
        $this->assertTrue($only->fresh()->isSuperAdmin());
    }

    #[Test]
    public function only_super_admins_can_grant_super_admin(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('Content Editor')->givePermissionTo('users.manage');
        $this->actingAs($manager);
        $editor = User::factory()->create()->assignRole('Content Editor');

        $this->put("/team-desk/settings/team/{$editor->id}", ['role' => 'Super Admin'])->assertForbidden();
    }
}
