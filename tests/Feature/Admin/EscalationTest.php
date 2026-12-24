<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/** A team lead manages people and roles but is not a Super Admin. */
final class EscalationTest extends TestCase
{
    private User $lead;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'Team Lead', 'guard_name' => 'web'])->syncPermissions(['dashboard.view', 'users.manage', 'roles.manage', 'leads.view']);
        $this->lead = User::factory()->create()->assignRole('Team Lead');
        $this->actingAs($this->lead)->withSession(['auth.password_confirmed_at' => time()]);
    }

    #[Test]
    public function they_cannot_change_their_own_role(): void
    {
        $this->put("/team-desk/settings/team/{$this->lead->id}", ['role' => 'Team Lead'])->assertForbidden();
    }

    #[Test]
    public function they_cannot_hand_out_a_role_with_more_access_than_theirs(): void
    {
        $editor = User::factory()->create()->assignRole('Content Editor');

        $this->put("/team-desk/settings/team/{$editor->id}", ['role' => 'Apartments Manager'])->assertForbidden();
        $this->post('/team-desk/settings/team', ['name' => 'New', 'email' => 'new@example.test', 'role' => 'Spirits Manager'])->assertForbidden();
        $this->assertTrue($editor->fresh()->hasRole('Content Editor'));
    }

    #[Test]
    public function they_cannot_touch_a_super_admin(): void
    {
        User::factory()->create()->assignRole('Super Admin');
        $owner = User::factory()->create()->assignRole('Super Admin');

        $this->put("/team-desk/settings/team/{$owner->id}", ['role' => 'Team Lead'])->assertForbidden();
        $this->post("/team-desk/settings/team/{$owner->id}/deactivate")->assertForbidden();
        $this->assertTrue($owner->fresh()->isSuperAdmin());
    }

    #[Test]
    public function they_cannot_grant_permissions_they_do_not_hold(): void
    {
        $role = Role::findByName('Team Lead');

        $this->put("/team-desk/settings/roles/{$role->id}", ['permissions' => ['users.manage', 'backups.manage']])->assertForbidden();
        $this->post('/team-desk/settings/roles', ['name' => 'Everything', 'permissions' => ['backups.manage']])->assertForbidden();
        $this->assertFalse($role->fresh()->hasPermissionTo('backups.manage'));
    }

    #[Test]
    public function they_can_still_manage_people_and_roles_within_their_access(): void
    {
        $viewer = Role::create(['name' => 'Viewer', 'guard_name' => 'web']);
        $viewer->syncPermissions(['dashboard.view']);
        $person = User::factory()->create()->assignRole('Viewer');

        $this->put("/team-desk/settings/roles/{$viewer->id}", ['permissions' => ['dashboard.view', 'leads.view']])->assertRedirect();
        $this->put("/team-desk/settings/team/{$person->id}", ['role' => 'Viewer', 'job_title' => 'Assistant'])->assertRedirect();
        $this->assertSame('Assistant', $person->fresh()->job_title);
    }

    #[Test]
    public function team_roles_and_backups_ask_for_the_password_again(): void
    {
        $this->flushSession();
        $owner = User::factory()->create()->assignRole('Super Admin');

        foreach (['/team-desk/settings/team', '/team-desk/settings/roles', '/team-desk/settings/system'] as $page) {
            $this->actingAs($owner)->get($page)->assertRedirect(route('password.confirm'));
        }
    }
}
