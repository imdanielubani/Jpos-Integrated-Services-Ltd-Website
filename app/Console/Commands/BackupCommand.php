<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Audit\Audit;
use App\Backups\Backups;
use Illuminate\Console\Command;
use Throwable;

final class BackupCommand extends Command
{
    protected $signature = 'jpos:backup';

    protected $description = 'Back up the database and uploaded media to private storage';

    public function handle(Backups $backups): int
    {
        try {
            $name = $backups->create();
        } catch (Throwable $e) {
            report($e);
            $this->error('Backup failed: '.$e->getMessage());

            return self::FAILURE;
        }
        Audit::record('created', 'backups', null, "Created the backup {$name}");
        $this->info("Backup saved as {$name}.");

        return self::SUCCESS;
    }
}
