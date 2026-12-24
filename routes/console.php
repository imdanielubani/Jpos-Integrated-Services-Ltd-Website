<?php

use Illuminate\Support\Facades\Schedule;

// Needs one cron entry on the server: * * * * * php artisan schedule:run
Schedule::command('jpos:backup')->dailyAt('02:30')->timezone('Africa/Lagos')->withoutOverlapping()->onOneServer();
Schedule::command('queue:prune-failed', ['--hours' => 24 * 30])->weekly();
Schedule::call(fn () => cache()->forever('jpos.scheduler.last_run', now()->getTimestamp()))->everyMinute()->name('scheduler-heartbeat');
