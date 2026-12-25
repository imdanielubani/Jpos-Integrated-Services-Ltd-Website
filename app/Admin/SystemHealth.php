<?php

declare(strict_types=1);

namespace App\Admin;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

/** Plain checks of how the server is set up. Nothing here reveals a secret. */
final class SystemHealth
{
    private const SCHEDULER_STALE_SECONDS = 300;

    /** @return list<array{label: string, ok: bool, detail: string}> */
    public function checks(): array
    {
        $lastRun = (int) cache('jpos.scheduler.last_run', 0);

        return [
            $this->check('Live mode', app()->isProduction() && ! config('app.debug'),
                app()->isProduction() ? (config('app.debug') ? 'Debug is on. Set APP_DEBUG=false.' : 'Production, debug off.') : 'Environment is '.app()->environment().'.'),
            $this->check('Secure address', str_starts_with((string) config('app.url'), 'https://'), (string) config('app.url')),
            $this->check('Database', $this->databaseWorks(), ucfirst((string) config('database.default'))),
            $this->uploadsCheck(),
            $this->check('Email sending', ! in_array(config('mail.default'), ['log', 'array'], true),
                in_array(config('mail.default'), ['log', 'array'], true) ? 'Emails are only written to the log file.' : 'Sending with '.config('mail.default').'.'),
            $this->senderCheck(),
            $this->check('Queue', config('queue.default') !== 'sync', config('queue.default') === 'sync' ? 'Emails send during the request.' : 'Using the '.config('queue.default').' queue.'),
            $this->check('Scheduler', $lastRun > now()->getTimestamp() - self::SCHEDULER_STALE_SECONDS,
                $lastRun ? 'Last ran '.now()->setTimestamp($lastRun)->diffForHumans().'.' : 'Has not run. Add the cron entry from the deployment guide.'),
            $this->check('Two step sign in required', (bool) config('jpos.admin.require_two_factor'), config('jpos.admin.require_two_factor') ? 'Required for everyone.' : 'Optional. Set JPOS_REQUIRE_TWO_FACTOR=true.'),
            $this->check('Cached configuration', app()->configurationIsCached(), app()->configurationIsCached() ? 'Cached.' : 'Run php artisan optimize after each deploy.'),
        ];
    }

    /** @return array<string, string> */
    public function facts(): array
    {
        $free = @disk_free_space(storage_path());

        return [
            'PHP' => PHP_VERSION,
            'Laravel' => app()->version(),
            'Timezone' => (string) config('app.timezone'),
            'Free disk space' => $free === false ? 'Unknown' : number_format($free / 1_073_741_824, 1).' GB',
        ];
    }

    /** StackMail, like most mail hosts, only sends as the mailbox that signed in. */
    private function senderCheck(): array
    {
        $username = (string) config('mail.mailers.smtp.username');
        $from = (string) config('mail.from.address');
        if (config('mail.default') !== 'smtp' || ! str_contains($username, '@')) {
            return $this->check('Sender address', $from !== '' && $from !== 'hello@example.com', $from !== '' ? 'Emails come from '.$from.'.' : 'Set MAIL_FROM_ADDRESS.');
        }

        return $this->check('Sender address', strcasecmp($username, $from) === 0, strcasecmp($username, $from) === 0
            ? 'Emails come from '.$from.', the mailbox that signs in.'
            : 'MAIL_FROM_ADDRESS should be '.$username.', the mailbox that signs in.');
    }

    private function databaseWorks(): bool
    {
        try {
            DB::select('select 1');

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    /** @return array{label: string, ok: bool, detail: string} */
    /**
     * Uploads are either linked into public/storage, or saved straight into
     * the web folder on hosts that do not serve linked files.
     *
     * @return array{label: string, ok: bool, detail: string}
     */
    private function uploadsCheck(): array
    {
        $writable = is_writable(Storage::disk('public')->path(''));
        $direct = config('filesystems.disks.public.root') !== storage_path('app/public');
        $reachable = $direct || is_link(public_path('storage'));

        return $this->check('Uploads folder', $writable && $reachable, match (true) {
            ! $writable => 'The uploads folder cannot be written to. Check its permissions.',
            $direct => 'Writable, saved straight into the web folder.',
            $reachable => 'Writable and linked.',
            default => 'Run php artisan storage:link.',
        });
    }

    private function check(string $label, bool $ok, string $detail): array
    {
        return compact('label', 'ok', 'detail');
    }
}
