<?php

declare(strict_types=1);

namespace App\Auth;

use App\Models\User;
use Spatie\Permission\Models\Role;

/**
 * Nobody can hand out more access than they hold. A Super Admin may do
 * anything; everyone else can only grant, edit or manage roles whose
 * permissions they already have, and never their own access.
 */
final class Escalation
{
    /** @param list<string> $permissions */
    public static function canGrantPermissions(User $actor, array $permissions): bool
    {
        if ($actor->isSuperAdmin()) {
            return true;
        }
        $held = $actor->getAllPermissions()->pluck('name')->all();

        return array_diff($permissions, $held) === [];
    }

    public static function canGrantRole(User $actor, string $roleName): bool
    {
        if ($actor->isSuperAdmin()) {
            return true;
        }
        if ($roleName === Permissions::SUPER_ADMIN) {
            return false;
        }
        $role = Role::findByName($roleName, 'web');

        return self::canGrantPermissions($actor, $role->permissions->pluck('name')->all());
    }

    /** Whether the actor may change another person's role, details or access. */
    public static function canManageUser(User $actor, User $target): bool
    {
        if ($actor->isSuperAdmin()) {
            return ! $actor->is($target);
        }
        if ($actor->is($target) || $target->isSuperAdmin()) {
            return false;
        }

        return self::canGrantPermissions($actor, $target->getAllPermissions()->pluck('name')->all());
    }

    /** Whether the actor may change or delete this role. */
    public static function canEditRole(User $actor, Role $role): bool
    {
        if ($actor->isSuperAdmin()) {
            return true;
        }
        if ($actor->hasRole($role->name)) {
            return false;
        }

        return self::canGrantPermissions($actor, $role->permissions->pluck('name')->all());
    }
}
