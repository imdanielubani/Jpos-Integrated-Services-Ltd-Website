<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Audit\Audit;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Request;

/**
 * Adds sign ins, sign outs, failed attempts, lockouts and password resets
 * to the audit trail, and keeps each administrator's last sign in.
 */
final class RecordAuthenticationActivity
{
    public function login(Login $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        $event->user->forceFill(['last_login_at' => now(), 'last_login_ip' => Request::ip()])->saveQuietly();
        Audit::record('signed_in', 'security', $event->user, 'Signed in', user: $event->user);
    }

    public function logout(Logout $event): void
    {
        if ($event->user instanceof User) {
            Audit::record('signed_out', 'security', $event->user, 'Signed out', user: $event->user);
        }
    }

    public function failed(Failed $event): void
    {
        // The attempted email is kept so repeated attacks on one account show up.
        $email = is_string($event->credentials['email'] ?? null) ? $event->credentials['email'] : null;
        Audit::record('sign_in_failed', 'security', $event->user instanceof User ? $event->user : null, 'Failed sign in attempt', context: ['email' => $email]);
    }

    public function lockout(Lockout $event): void
    {
        Audit::record('locked_out', 'security', null, 'Too many sign in attempts', context: ['email' => $event->request->input('email')]);
    }

    public function passwordReset(PasswordReset $event): void
    {
        if ($event->user instanceof User) {
            Audit::record('password_reset', 'security', $event->user, 'Password reset', user: $event->user);
        }
    }

    /** @return array<class-string, string> */
    public function subscribe(Dispatcher $events): array
    {
        return [
            Login::class => 'login',
            Logout::class => 'logout',
            Failed::class => 'failed',
            Lockout::class => 'lockout',
            PasswordReset::class => 'passwordReset',
        ];
    }
}
