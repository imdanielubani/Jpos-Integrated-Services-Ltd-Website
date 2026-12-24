<?php

use Illuminate\Support\Facades\Schedule;

// Needs one cron entry on the server: * * * * * php artisan schedule:run
// Shared hosting cannot keep a worker running, so the scheduler drains the
// queue each minute. Set JPOS_QUEUE_FROM_SCHEDULER=false when a supervised
// worker (php artisan queue:work) runs instead.
if (config('jpos.queue_from_scheduler') && config('queue.default') !== 'sync') {
    Schedule::command('queue:work', ['--stop-when-empty', '--max-time' => 50, '--tries' => 3])
        ->everyMinute()->withoutOverlapping(5)->runInBackground();
}

Schedule::command('jpos:backup')->dailyAt('02:30')->timezone('Africa/Lagos')->withoutOverlapping()->onOneServer();
Schedule::command('queue:prune-failed', ['--hours' => 24 * 30])->weekly();
Schedule::call(fn () => cache()->forever('jpos.scheduler.last_run', now()->getTimestamp()))->everyMinute()->name('scheduler-heartbeat');
