<?php

declare(strict_types=1);

namespace App\Admin;

use App\Audit\Audit;
use App\Models\User;
use App\Notifications\AdministratorInvitation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * Creates an administrator account and emails a link to choose a password.
 * Nobody, including the person sending the invitation, ever sees or sets
 * the new administrator's password.
 */
final class InviteAdministrator
{
    /** @return array{user: User, url: string} */
    public function __invoke(string $name, string $email, string $role, ?User $invitedBy = null, ?string $jobTitle = null): array
    {
        Role::findByName($role, 'web');

        $user = DB::transaction(function () use ($name, $email, $role, $invitedBy, $jobTitle): User {
            $user = User::create([
                'name' => $name,
                'job_title' => $jobTitle,
                'email' => Str::lower($email),
                // An unusable random password until the invitation is accepted.
                'password' => Str::password(64),
                'invited_by' => $invitedBy?->id,
            ]);
            $user->syncRoles([$role]);

            Audit::record('invited', 'users', $user, "Invited {$user->name} as {$role}", new: ['name' => $user->name, 'email' => $user->email, 'role' => $role], user: $invitedBy);

            return $user;
        });

        $url = $this->invitationUrl($user);
        $user->notify(new AdministratorInvitation($url, $invitedBy?->name));

        return ['user' => $user, 'url' => $url];
    }

    /** A fresh single use link; it expires with the password reset window. */
    public function invitationUrl(User $user): string
    {
        $token = Password::broker()->createToken($user);

        return route('password.reset', ['token' => $token, 'email' => $user->email]);
    }
}
