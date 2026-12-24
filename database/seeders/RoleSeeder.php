<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Auth\Permissions;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Creates every permission and the five standard roles. Permissions a
 * Super Admin has since added to a role are kept; only the Super Admin
 * role is always reset to hold everything.
 */
final class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (Permissions::all() as $name) {
            Permission::findOrCreate($name, 'web');
        }

        foreach (Permissions::roles() as $roleName => $permissions) {
            $role = Role::findOrCreate($roleName, 'web');

            if ($roleName === Permissions::SUPER_ADMIN || $role->wasRecentlyCreated) {
                $role->syncPermissions($permissions);
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
