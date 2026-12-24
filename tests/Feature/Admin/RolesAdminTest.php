<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

final class RolesAdminTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // These screens ask for the password again; treat it as just confirmed.
        $this->withSession(['auth.password_confirmed_at' => time()]);
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));
    }

    #[Test]
    public function changing_a_role_changes_what_its_people_can_reach(): void
    {
        $editor = User::factory()->create()->assignRole('Content Editor');
        $role = Role::findByName('Content Editor');

        $this->put("/team-desk/settings/roles/{$role->id}", ['permissions' => ['dashboard.view', 'faqs.manage']])->assertRedirect();

        $this->actingAs($editor->fresh())->get('/team-desk/content/faqs')->assertOk();
        $this->actingAs($editor->fresh())->get('/team-desk/content/insights')->assertForbidden();
    }

    #[Test]
    public function custom_roles_can_be_created_with_known_permissions_only(): void
    {
        $this->post('/team-desk/settings/roles', ['name' => 'Front Desk', 'permissions' => ['dashboard.view', 'apartments.bookings']])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Role::findByName('Front Desk')->hasPermissionTo('apartments.bookings'));

        $this->post('/team-desk/settings/roles', ['name' => 'Odd', 'permissions' => ['everything.always']])->assertSessionHasErrors('permissions.0');
    }

    #[Test]
    public function the_super_admin_role_is_locked(): void
    {
        $role = Role::findByName('Super Admin');

        $this->put("/team-desk/settings/roles/{$role->id}", ['permissions' => []])->assertStatus(422);
        $this->delete("/team-desk/settings/roles/{$role->id}")->assertStatus(422);
    }

    #[Test]
    public function roles_in_use_cannot_be_deleted(): void
    {
        User::factory()->create()->assignRole('Content Editor');

        $this->delete('/team-desk/settings/roles/'.Role::findByName('Content Editor')->id)->assertSessionHas('error');
    }
}
