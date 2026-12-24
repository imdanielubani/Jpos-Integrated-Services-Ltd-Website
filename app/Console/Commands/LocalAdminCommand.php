<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Auth\Permissions;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

/**
 * Creates or updates a Super Admin from LOCAL_ADMIN_EMAIL and
 * LOCAL_ADMIN_PASSWORD so the dashboard can be tried on this computer.
 * It refuses to run anywhere but the local environment; live accounts
 * are always created by invitation.
 */
final class LocalAdminCommand extends Command
{
    protected $signature = 'jpos:local-admin';

    protected $description = 'Create or update the local testing Super Admin from LOCAL_ADMIN_EMAIL and LOCAL_ADMIN_PASSWORD';

    public function handle(): int
    {
        if (! app()->environment('local')) {
            $this->error('This only works when APP_ENV=local. On a live server, use php artisan jpos:invite-admin.');

            return self::FAILURE;
        }

        $email = mb_strtolower(trim((string) config('jpos.admin.local_email')));
        $password = (string) config('jpos.admin.local_password');
        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $this->error('Set LOCAL_ADMIN_EMAIL and LOCAL_ADMIN_PASSWORD in .env first.');

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        $created = ! $user->exists;
        $user->forceFill([
            // The name from .env, else the name already chosen, else the role.
            'name' => trim((string) config('jpos.admin.local_name')) ?: ($user->name ?: 'Super Admin'),
            'password' => Hash::make($password),
            'is_active' => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();
        $user->syncRoles([Permissions::SUPER_ADMIN]);

        $this->info(($created ? 'Created' : 'Updated')." the local Super Admin {$email}. Sign in with the password from .env.");
        if (mb_strlen($password) < 12) {
            $this->warn('That password is shorter than the 12 characters live accounts need. Fine for testing on this computer only.');
        }

        return self::SUCCESS;
    }
}
