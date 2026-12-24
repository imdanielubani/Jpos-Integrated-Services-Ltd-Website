<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Admin\SystemHealth;
use App\Models\User;
use Illuminate\Console\Command;

/** Run after each deploy: lists what is set up and what still needs attention. */
final class CheckCommand extends Command
{
    protected $signature = 'jpos:check {--strict : Exit with an error when any check needs attention}';

    protected $description = 'Check that the website is set up correctly for live use';

    public function handle(SystemHealth $health): int
    {
        $checks = [
            ...$health->checks(),
            [
                'label' => 'Dashboard address',
                'ok' => strlen((string) config('jpos.admin.path')) >= 12,
                'detail' => config('jpos.admin.path') ? 'Set (kept private).' : 'JPOS_ADMIN_PATH is empty, so the dashboard is off.',
            ],
            [
                'label' => 'Super Admin',
                'ok' => $hasOwner = User::role('Super Admin')->where('is_active', true)->exists(),
                'detail' => $hasOwner ? 'At least one active Super Admin.' : 'None yet. Run php artisan jpos:invite-admin.',
            ],
        ];

        $this->table(['', 'Check', 'Detail'], array_map(
            fn (array $c): array => [$c['ok'] ? 'OK' : 'ATTENTION', $c['label'], $c['detail']],
            $checks,
        ));
        foreach ($health->facts() as $label => $value) {
            $this->line("{$label}: {$value}");
        }

        $failing = count(array_filter($checks, fn (array $c): bool => ! $c['ok']));
        $this->newLine();
        $failing ? $this->warn("{$failing} item(s) need attention.") : $this->info('Everything checked is set up.');

        return $failing && $this->option('strict') ? self::FAILURE : self::SUCCESS;
    }
}
