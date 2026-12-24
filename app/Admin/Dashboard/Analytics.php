<?php

declare(strict_types=1);

namespace App\Admin\Dashboard;

use App\Leads\LeadAccess;
use App\Models\BookingEnquiry;
use App\Models\Lead;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Reports built only from enquiries actually received. Nothing is
 * estimated: when there is no data the figure says so.
 */
final class Analytics
{
    private const SAME_DAY_HOURS = 24;

    private const TOP_PAGES = 8;

    public function __construct(private readonly Period $period) {}

    /** @return array{total: int, converted: int, rate: ?float, median_hours: ?float, same_day: ?float, answered: int} */
    public function summary(User $user): array
    {
        $leads = $this->leads($user)->get(['status', 'created_at', 'first_contacted_at']);
        $hours = $this->responseHours($leads);
        $converted = $leads->where('status', 'converted')->count();

        return [
            'total' => $leads->count(),
            'converted' => $converted,
            'rate' => $leads->isEmpty() ? null : round(100 * $converted / $leads->count(), 1),
            'median_hours' => $this->median($hours),
            'same_day' => $hours->isEmpty() ? null : round(100 * $hours->filter(fn (float $h): bool => $h <= self::SAME_DAY_HOURS)->count() / $hours->count(), 1),
            'answered' => $hours->count(),
        ];
    }

    /** @return list<array{label: string, value: int}> */
    public function byStatus(User $user): array
    {
        $counts = $this->leads($user)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return collect(Lead::STATUSES)->map(fn (string $label, string $key): array => ['label' => $label, 'value' => (int) ($counts[$key] ?? 0)])
            ->values()->all();
    }

    /** @return list<array{label: string, value: int}> */
    public function byCategory(User $user): array
    {
        return $this->leads($user)->selectRaw('category, count(*) as total')->groupBy('category')->pluck('total', 'category')
            ->map(fn ($total, string $key): array => ['label' => Lead::CATEGORIES[$key][0] ?? $key, 'value' => (int) $total])
            ->sortByDesc('value')->values()->all();
    }

    /** @return list<array{label: string, value: ?float, answered: int}> median hours to first contact, per division */
    public function responseByDivision(User $user): array
    {
        $leads = $this->leads($user)->whereNotNull('first_contacted_at')->get(['division', 'created_at', 'first_contacted_at'])->groupBy('division');

        return collect(Lead::DIVISIONS)->only(LeadAccess::divisions($user))
            ->map(function (string $label, string $key) use ($leads): array {
                $hours = $this->responseHours($leads[$key] ?? collect());

                return ['label' => $label, 'value' => $this->median($hours), 'answered' => $hours->count()];
            })->values()->all();
    }

    /** @return list<array{label: string, value: int}> the website pages enquiries were sent from */
    public function sourcePages(User $user): array
    {
        return $this->leads($user)->whereNotNull('source_page')->pluck('source_page')
            ->map(fn (string $url): string => '/'.ltrim((string) parse_url($url, PHP_URL_PATH), '/'))
            ->countBy()->sortDesc()->take(self::TOP_PAGES)
            ->map(fn (int $total, string $path): array => ['label' => $path, 'value' => $total])->values()->all();
    }

    /** @return list<array{label: string, value: int, confirmed: int}> WhatsApp booking taps per apartment */
    public function bookingsByApartment(User $user): array
    {
        if (! $user->can('apartments.bookings')) {
            return [];
        }

        return BookingEnquiry::query()->whereBetween('created_at', $this->period->utc())
            ->selectRaw("apartment_name, count(*) as total, sum(case when status = 'confirmed' then 1 else 0 end) as confirmed")
            ->groupBy('apartment_name')->orderByDesc('total')->get()
            ->map(fn ($row): array => ['label' => (string) $row->apartment_name, 'value' => (int) $row->total, 'confirmed' => (int) $row->confirmed])
            ->all();
    }

    /** @return Builder<Lead> */
    private function leads(User $user): Builder
    {
        if (! $user->can('leads.view')) {
            return Lead::query()->whereRaw('1 = 0');
        }

        return LeadAccess::scope(Lead::query(), $user)->whereBetween('created_at', $this->period->utc());
    }

    /** @return Collection<int, float> */
    private function responseHours(Collection $leads): Collection
    {
        return $leads->filter(fn (Lead $l): bool => $l->first_contacted_at !== null)
            ->map(fn (Lead $l): float => max(0, CarbonImmutable::parse($l->created_at)->diffInMinutes(CarbonImmutable::parse($l->first_contacted_at)) / 60))
            ->values();
    }

    private function median(Collection $values): ?float
    {
        if ($values->isEmpty()) {
            return null;
        }

        return round((float) $values->median(), 1);
    }
}
