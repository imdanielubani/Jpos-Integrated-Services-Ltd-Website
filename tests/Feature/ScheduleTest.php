<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Schedule as ScheduleFacade;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ScheduleTest extends TestCase
{
    /** @return list<string> */
    private function commands(): array
    {
        return collect(app(Schedule::class)->events())->map(fn ($e): string => (string) ($e->command ?? $e->description))->all();
    }

    #[Test]
    public function backups_and_the_heartbeat_are_scheduled(): void
    {
        $commands = implode("\n", $this->commands());

        $this->assertStringContainsString('jpos:backup', $commands);
        $this->assertStringContainsString('scheduler-heartbeat', $commands);
    }

    #[Test]
    public function queued_emails_are_sent_by_the_scheduler_on_shared_hosting(): void
    {
        // The test environment queues synchronously, so check the rule as production loads it.
        config(['queue.default' => 'database', 'jpos.queue_from_scheduler' => true]);
        app()->instance(Schedule::class, new Schedule);
        ScheduleFacade::clearResolvedInstance(Schedule::class);
        require base_path('routes/console.php');

        $this->assertStringContainsString('queue:work', implode("\n", $this->commands()));
    }
}
