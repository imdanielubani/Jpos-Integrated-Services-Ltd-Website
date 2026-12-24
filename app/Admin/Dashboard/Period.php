<?php

declare(strict_types=1);

namespace App\Admin\Dashboard;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

/**
 * The date range a dashboard view covers, and the same length of time just
 * before it for comparisons. Dates are in Lagos time.
 */
final readonly class Period
{
    public const PRESETS = ['7d' => 'Last 7 days', '30d' => 'Last 30 days', '90d' => 'Last 90 days', '12m' => 'Last 12 months'];

    /** The longest custom range, to keep reports quick. */
    private const MAX_DAYS = 731;

    public function __construct(
        public CarbonImmutable $from,
        public CarbonImmutable $to,
        public string $key,
    ) {}

    public static function fromRequest(Request $request): self
    {
        $tz = config('jpos.admin.timezone', 'Africa/Lagos');
        $today = CarbonImmutable::now($tz)->startOfDay();
        $key = (string) $request->query('range', '30d');

        if ($key === 'custom') {
            try {
                $from = CarbonImmutable::createFromFormat('Y-m-d', (string) $request->query('from'), $tz)->startOfDay();
                $to = CarbonImmutable::createFromFormat('Y-m-d', (string) $request->query('to'), $tz)->startOfDay();
            } catch (\Throwable) {
                return self::preset('30d', $today);
            }

            if ($from->gt($to) || $from->diffInDays($to) > self::MAX_DAYS) {
                return self::preset('30d', $today);
            }

            return new self($from, $to->min($today)->endOfDay(), 'custom');
        }

        return self::preset(array_key_exists($key, self::PRESETS) ? $key : '30d', $today);
    }

    private static function preset(string $key, CarbonImmutable $today): self
    {
        $from = match ($key) {
            '7d' => $today->subDays(6),
            '90d' => $today->subDays(89),
            '12m' => $today->subMonthsNoOverflow(12)->addDay(),
            default => $today->subDays(29),
        };

        return new self($from, $today->endOfDay(), $key);
    }

    public function days(): int
    {
        return (int) $this->from->diffInDays($this->to->startOfDay()) + 1;
    }

    public function previous(): self
    {
        $length = $this->days();

        return new self($this->from->subDays($length), $this->from->subSecond(), $this->key);
    }

    /** Bars by day up to ~2 months, by week up to ~6 months, then by month. */
    public function bucket(): string
    {
        return match (true) {
            $this->days() <= 62 => 'day',
            $this->days() <= 190 => 'week',
            default => 'month',
        };
    }

    /** @return array{0: CarbonImmutable, 1: CarbonImmutable} UTC bounds for queries. */
    public function utc(): array
    {
        return [$this->from->utc(), $this->to->utc()];
    }

    public function label(): string
    {
        return $this->key === 'custom'
            ? $this->from->format('j M Y').' to '.$this->to->format('j M Y')
            : self::PRESETS[$this->key];
    }
}
