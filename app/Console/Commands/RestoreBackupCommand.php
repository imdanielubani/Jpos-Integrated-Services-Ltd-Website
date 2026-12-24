<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Audit\Audit;
use App\Backups\Backups;
use App\Content\ContentCache;
use Illuminate\Console\Command;
use Throwable;

/** Restoring replaces everything, so it is only possible from the server's command line. */
final class RestoreBackupCommand extends Command
{
    protected $signature = 'jpos:restore-backup {name : Backup file name, or a full path to a backup zip} {--force : Skip the confirmation}';

    protected $description = 'Replace the database and media with a backup';

    public function handle(Backups $backups): int
    {
        $name = (string) $this->argument('name');
        $file = $backups->path($name) ?? (is_file($name) ? $name : null);
        if (! $file) {
            $this->error('Backup not found.');

            return self::FAILURE;
        }
        if (! $this->option('force') && ! $this->confirm('This replaces all website data and media with the backup. Continue?')) {
            return self::FAILURE;
        }

        try {
            $backups->restore($file);
        } catch (Throwable $e) {
            report($e);
            $this->error('Restore failed, nothing in the database was changed: '.$e->getMessage());

            return self::FAILURE;
        }
        ContentCache::flushAll();
        Audit::record('restored', 'backups', null, 'Restored the backup '.basename($file));
        $this->info('Backup restored.');

        return self::SUCCESS;
    }
}
