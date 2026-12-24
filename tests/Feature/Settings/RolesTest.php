<?php

declare(strict_types=1);

namespace Tests\Feature\Settings;

use App\Auth\Permissions;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RolesTest extends TestCase
{
    #[Test]
    public function the_five_roles_exist_with_their_permissions(): void
    {
        $apartments = User::factory()->create()->assignRole('Apartments Manager');
        $editor = User::factory()->create()->assignRole('Content Editor');
        $owner = User::factory()->create()->assignRole(Permissions::SUPER_ADMIN);

        $this->assertTrue($apartments->can('apartments.bookings'));
        $this->assertFalse($apartments->can('spirits.trade'));
        $this->assertFalse($apartments->can('users.manage'));
        $this->assertTrue($editor->can('insights.manage'));
        $this->assertFalse($editor->can('leads.view'));
        $this->assertTrue($owner->can('roles.manage'));
        $this->assertCount(count(Permissions::all()), $owner->getAllPermissions());
    }
}
