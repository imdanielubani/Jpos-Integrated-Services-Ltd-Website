<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Audit\Audit;
use App\Auth\Permissions;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * Creates the live server's Super Admin from LIVE_ADMIN_EMAIL and
 * LIVE_ADMIN_PASSWORD. The password must meet the production rules, an
 * existing account's password is only replaced with --reset, and the
 * password should be deleted from .env as soon as this has run.
 */
final class LiveAdminCommand extends Command
{
    protected $signature = 'jpos:live-admin {--reset : Replace the password of an existing account}';

    protected $description = 'Create the live Super Admin from LIVE_ADMIN_EMAIL and LIVE_ADMIN_PASSWORD';

    public function handle(): int
    {
        $email = mb_strtolower(trim((string) config('jpos.admin.live_email')));
        $password = (string) config('jpos.admin.live_password');

        $validator = Validator::make(compact('email', 'password'), [
            'email' => ['required', 'email:rfc'],
            // Production rules: 12 or more characters, mixed case, a number, a
            // symbol, and not found in public lists of leaked passwords.
            'password' => ['required', Password::min(12)->mixedCase()->numbers()->symbols()->uncompromised()],
        ], [], ['email' => 'LIVE_ADMIN_EMAIL', 'password' => 'LIVE_ADMIN_PASSWORD']);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        if ($user->exists && ! $this->option('reset')) {
            $this->warn("{$email} already exists, so nothing was changed. Add --reset to replace its password.");

            return self::FAILURE;
        }

        $created = ! $user->exists;
        $user->forceFill([
            // The name from .env, else the name already chosen, else the role.
            'name' => trim((string) config('jpos.admin.live_name')) ?: ($user->name ?: 'Super Admin'),
            'password' => Hash::make($password),
            'is_active' => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
            'remember_token' => null,
        ])->save();
        $user->syncRoles([Permissions::SUPER_ADMIN]);
        Audit::record($created ? 'created' : 'password_reset', 'users', $user,
            ($created ? 'Created' : 'Reset the password of')." the Super Admin {$email} from the server command line");

        $this->info(($created ? 'Created' : 'Updated')." the Super Admin {$email}.");
        $this->warn('Now delete LIVE_ADMIN_PASSWORD from .env, run php artisan optimize, then sign in and turn on two step sign in.');

        return self::SUCCESS;
    }
}
