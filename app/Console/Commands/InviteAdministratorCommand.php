<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Admin\InviteAdministrator;
use App\Auth\Permissions;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/**
 * Creates the first Super Admin, or any administrator, from the server.
 * After that, Super Admins invite colleagues from the dashboard.
 */
final class InviteAdministratorCommand extends Command
{
    protected $signature = 'jpos:invite-admin
        {email : Email address of the new administrator}
        {name : Full name}
        {--role=Super Admin : One of the dashboard roles}
        {--show-link : Also print the invitation link here, for servers that cannot send email yet}';

    protected $description = 'Invite an administrator to the dashboard';

    public function handle(InviteAdministrator $invite): int
    {
        if (blank(config('jpos.admin.path'))) {
            $this->error('Set JPOS_ADMIN_PATH in the server environment first. The dashboard is switched off without it.');

            return self::FAILURE;
        }

        $data = ['email' => $this->argument('email'), 'name' => $this->argument('name'), 'role' => $this->option('role')];
        $validator = Validator::make($data, [
            'email' => ['required', 'email:rfc', 'max:190', 'unique:'.User::class.',email'],
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'in:'.implode(',', array_keys(Permissions::roles()))],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        ['user' => $user, 'url' => $url] = $invite($data['name'], $data['email'], $data['role']);

        $this->info("Invitation sent to {$user->email} as {$data['role']}.");
        if ($this->option('show-link')) {
            $this->line('Single use link (keep it private): '.$url);
        }

        return self::SUCCESS;
    }
}
