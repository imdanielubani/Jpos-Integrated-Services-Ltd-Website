<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Admin\InviteAdministrator;
use App\Audit\Audit;
use App\Auth\Escalation;
use App\Auth\Permissions;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\AdministratorInvitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

/**
 * The dashboard team. People join only by invitation and choose their own
 * password; nobody else ever sees or sets it.
 */
final class UserController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.users.index', [
            'users' => User::with('roles:id,name', 'inviter:id,name')->orderByDesc('is_active')->orderBy('name')->get(),
            // Only the roles this person is allowed to hand out.
            'roles' => Role::orderBy('name')->pluck('name', 'name')
                ->filter(fn (string $role): bool => Escalation::canGrantRole($request->user(), $role))->all(),
        ]);
    }

    public function store(Request $request, InviteAdministrator $invite): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190', Rule::unique(User::class, 'email')],
            'job_title' => ['nullable', 'string', 'max:120'],
            'role' => ['required', Rule::exists('roles', 'name')],
        ]);
        $this->guardRole($request, $data['role']);

        $invite($data['name'], $data['email'], $data['role'], $request->user(), $data['job_title'] ?? null);

        return back()->with('success', "Invitation sent to {$data['email']}. The link works for ".config('auth.passwords.users.expire').' minutes.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::exists('roles', 'name')],
            'job_title' => ['nullable', 'string', 'max:120'],
        ]);
        $this->guardUser($request, $user);
        $this->guardRole($request, $data['role']);
        $old = ['role' => $user->getRoleNames()->first(), 'job_title' => $user->job_title];

        if ($old['role'] === Permissions::SUPER_ADMIN && $data['role'] !== Permissions::SUPER_ADMIN) {
            $this->keepOneSuperAdmin($user);
        }

        DB::transaction(function () use ($user, $data): void {
            $user->update(['job_title' => $data['job_title'] ?? null]);
            $user->syncRoles([$data['role']]);
        });
        Audit::record('updated', 'users', $user, "Changed {$user->name} to {$data['role']}", old: $old, new: $data);

        return back()->with('success', "{$user->name} saved.");
    }

    public function deactivate(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 422, 'You cannot deactivate your own account.');
        $this->guardUser($request, $user);
        if ($user->isSuperAdmin()) {
            $this->keepOneSuperAdmin($user);
        }

        $user->forceFill(['is_active' => false, 'remember_token' => null])->save();
        Audit::record('deactivated', 'users', $user, "Deactivated {$user->name}");

        return back()->with('success', "{$user->name} can no longer sign in. Any open session ends on their next click.");
    }

    public function reactivate(Request $request, User $user): RedirectResponse
    {
        $this->guardUser($request, $user);
        $user->forceFill(['is_active' => true])->save();
        Audit::record('reactivated', 'users', $user, "Reactivated {$user->name}");

        return back()->with('success', "{$user->name} can sign in again.");
    }

    public function resend(Request $request, User $user, InviteAdministrator $invite): RedirectResponse
    {
        $this->guardUser($request, $user);
        abort_if($user->last_login_at !== null, 422, 'This person has already signed in.');
        $user->notify(new AdministratorInvitation($invite->invitationUrl($user), $request->user()->name));
        Audit::record('invited', 'users', $user, "Sent a new invitation to {$user->name}");

        return back()->with('success', "A new invitation was sent to {$user->email}.");
    }

    /** Only a Super Admin grants Super Admin; others only grant roles within their own access. */
    private function guardRole(Request $request, string $role): void
    {
        abort_unless(Escalation::canGrantRole($request->user(), $role), 403, 'You can only give a role whose access you have yourself.');
    }

    /** Nobody changes their own access, and only a Super Admin changes a Super Admin. */
    private function guardUser(Request $request, User $user): void
    {
        abort_unless(Escalation::canManageUser($request->user(), $user), 403, 'You cannot change this person\'s access.');
    }

    private function keepOneSuperAdmin(User $user): void
    {
        $others = User::role(Permissions::SUPER_ADMIN)->where('is_active', true)->whereKeyNot($user->id)->count();
        if ($others === 0) {
            back()->with('error', 'There must always be at least one active Super Admin.')->throwResponse();
        }
    }
}
