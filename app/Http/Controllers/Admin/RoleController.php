<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Auth\Escalation;
use App\Auth\Permissions;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Roles and what each may do. The Super Admin role always holds every
 * permission and cannot be edited or deleted, so nobody can lock the
 * business out of its own dashboard.
 */
final class RoleController extends Controller
{
    public function index(): View
    {
        return view('admin.roles.index', [
            'roles' => Role::with('permissions:id,name')->withCount('users')->orderBy('name')->get(),
            'modules' => Permissions::modules(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('roles', 'name')],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [Rule::in(Permissions::all())],
        ]);
        abort_unless(Escalation::canGrantPermissions($request->user(), $data['permissions'] ?? []), 403, 'You can only give permissions you have yourself.');
        $role = Role::create(['name' => $data['name'], 'guard_name' => 'web']);
        $role->syncPermissions($data['permissions'] ?? []);
        Audit::record('created', 'roles', $role, "Created the role {$role->name}", new: ['permissions' => $data['permissions'] ?? []]);

        return back()->with('success', "Role {$role->name} created.");
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        abort_if($role->name === Permissions::SUPER_ADMIN, 422, 'The Super Admin role always has every permission.');
        $data = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [Rule::in(Permissions::all())],
        ]);
        abort_unless(Escalation::canEditRole($request->user(), $role), 403, 'You cannot change your own role or one with more access than yours.');
        $old = $role->permissions->pluck('name')->sort()->values()->all();
        $new = collect($data['permissions'] ?? [])->sort()->values()->all();
        abort_unless(Escalation::canGrantPermissions($request->user(), $new), 403, 'You can only give permissions you have yourself.');

        $role->syncPermissions($new);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Audit::record('permissions_changed', 'roles', $role, "Changed what {$role->name} can do", old: ['permissions' => $old], new: ['permissions' => $new]);

        return back()->with('success', "{$role->name} saved. Changes apply on each person's next click.");
    }

    public function destroy(Request $request, Role $role): RedirectResponse
    {
        abort_if($role->name === Permissions::SUPER_ADMIN, 422, 'The Super Admin role cannot be deleted.');
        abort_unless(Escalation::canEditRole($request->user(), $role), 403);
        if ($role->users()->exists()) {
            return back()->with('error', 'Move everyone to another role before deleting this one.');
        }
        Audit::record('deleted', 'roles', $role, "Deleted the role {$role->name}", old: ['permissions' => $role->permissions->pluck('name')->all()]);
        $role->delete();

        return back()->with('success', 'Role deleted.');
    }
}
