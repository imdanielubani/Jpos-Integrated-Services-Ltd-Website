<?php

declare(strict_types=1);

namespace App\Admin\Dashboard;

use App\Leads\LeadAccess;
use App\Models\Apartment;
use App\Models\BookingEnquiry;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Property;
use App\Models\PropertySubmission;
use App\Models\QuoteRequest;
use App\Models\TradeAccount;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * Figures for the dashboard overview, counted from real records only.
 * Each figure is included only if the administrator may see that module.
 */
final class DashboardStats
{
    public function __construct(private readonly Period $period) {}

    /** @return list<array{key: string, label: string, value: int, previous: ?int, note: string, url: ?string}> */
    public function cards(User $user): array
    {
        $cards = [];

        if ($user->can('leads.view')) {
            $cards[] = $this->card('leads', 'Enquiries received', $this->inPeriod(LeadAccess::scope(Lead::query(), $user)), $this->inPrevious(LeadAccess::scope(Lead::query(), $user)), 'All website forms', 'admin.leads.index');
        }
        if ($user->can('apartments.bookings')) {
            $cards[] = $this->card('bookings', 'WhatsApp booking taps', $this->inPeriod(BookingEnquiry::query()), $this->inPrevious(BookingEnquiry::query()),
                BookingEnquiry::where('status', 'confirmed')->whereBetween('updated_at', $this->period->utc())->count().' marked confirmed by the team', 'admin.bookings.index');
        }
        if ($user->can('spirits.trade')) {
            $cards[] = $this->card('trade', 'Trade accounts to review', TradeAccount::where('status', 'pending')->count(), null,
                self::count($this->inPeriod(QuoteRequest::query()), 'quote request').' in this period', 'admin.trade.index');
        }
        if ($user->can('properties.submissions')) {
            $cards[] = $this->card('submissions', 'Property submissions to review', PropertySubmission::whereIn('status', ['new', 'info_requested'])->count(), null,
                self::count($this->inPeriod(Lead::where('category', 'property_enquiry')), 'property enquiry').' in this period', 'admin.submissions.index');
        }

        return $cards;
    }

    /**
     * Enquiries per day, week or month across the period, zero filled.
     *
     * @return list<array{label: string, title: string, value: int}>
     */
    public function enquiriesOverTime(User $user): array
    {
        $tz = $this->period->from->getTimezone();
        $dates = collect();
        if ($user->can('leads.view')) {
            $dates = $dates->merge($this->createdDates(LeadAccess::scope(Lead::query(), $user)));
        }
        if ($user->can('apartments.bookings')) {
            $dates = $dates->merge($this->createdDates(BookingEnquiry::query()));
        }

        $bucket = $this->period->bucket();
        $counts = $dates->map(fn (CarbonImmutable $date): string => $this->bucketKey($date->setTimezone($tz), $bucket))->countBy();

        $series = [];
        $cursor = $this->bucketStart($this->period->from, $bucket);
        while ($cursor->lte($this->period->to)) {
            $key = $this->bucketKey($cursor, $bucket);
            $series[] = [
                'label' => match ($bucket) {
                    'day' => $cursor->format('j M'),
                    'week' => $cursor->format('j M'),
                    default => $cursor->format('M Y'),
                },
                'title' => match ($bucket) {
                    'day' => $cursor->format('l j F'),
                    'week' => 'Week of '.$cursor->format('j F'),
                    default => $cursor->format('F Y'),
                },
                'value' => $counts->get($key, 0),
            ];
            $cursor = match ($bucket) {
                'day' => $cursor->addDay(),
                'week' => $cursor->addWeek(),
                default => $cursor->addMonthNoOverflow(),
            };
        }

        return $series;
    }

    /** @return list<array{label: string, value: int}> enquiries by division, largest first */
    public function byDivision(User $user): array
    {
        if (! $user->can('leads.view')) {
            return [];
        }

        $counts = LeadAccess::scope(Lead::query(), $user)->whereBetween('created_at', $this->period->utc())
            ->selectRaw('division, count(*) as total')->groupBy('division')->pluck('total', 'division');

        if ($user->can('apartments.bookings')) {
            $counts['apartments'] = ($counts['apartments'] ?? 0) + $this->inPeriod(BookingEnquiry::query());
        }

        return collect(Lead::DIVISIONS)->only(LeadAccess::divisions($user))
            ->map(fn (string $label, string $key): array => ['label' => $label, 'value' => (int) ($counts[$key] ?? 0)])
            ->sortByDesc('value')->values()->all();
    }

    /** @return Collection<int, Lead> */
    public function recentLeads(User $user, int $limit = 8): Collection
    {
        if (! $user->can('leads.view')) {
            return collect();
        }

        return LeadAccess::scope(Lead::query(), $user)->with('assignee:id,name')->latest()->limit($limit)->get();
    }

    /** @return array<string, int> what is live on the website right now */
    public function catalogue(User $user): array
    {
        return array_filter([
            'Apartments live' => $user->can('apartments.view') ? Apartment::published()->count() : null,
            'Brands live' => $user->can('spirits.view') ? Brand::published()->count() : null,
            'Listings live' => $user->can('properties.view') ? Property::published()->count() : null,
            'Open enquiries' => $user->can('leads.view') ? LeadAccess::scope(Lead::open(), $user)->count() : null,
        ], fn (?int $value): bool => $value !== null);
    }

    private function card(string $key, string $label, int $value, ?int $previous, string $note, string $route): array
    {
        return [
            'key' => $key,
            'label' => $label,
            'value' => $value,
            'previous' => $previous,
            'note' => $note,
            'url' => Route::has($route) ? route($route) : null,
        ];
    }

    private static function count(int $value, string $noun): string
    {
        return $value.' '.Str::plural($noun, $value);
    }

    private function inPeriod(Builder $query): int
    {
        return (clone $query)->whereBetween('created_at', $this->period->utc())->count();
    }

    private function inPrevious(Builder $query): int
    {
        return (clone $query)->whereBetween('created_at', $this->period->previous()->utc())->count();
    }

    /** @return Collection<int, CarbonImmutable> */
    private function createdDates(Builder $query): Collection
    {
        return $query->whereBetween('created_at', $this->period->utc())->pluck('created_at')
            ->map(fn ($date): CarbonImmutable => CarbonImmutable::parse($date, 'UTC'));
    }

    private function bucketStart(CarbonImmutable $date, string $bucket): CarbonImmutable
    {
        return match ($bucket) {
            'day' => $date->startOfDay(),
            'week' => $date->startOfWeek(),
            default => $date->startOfMonth(),
        };
    }

    private function bucketKey(CarbonImmutable $date, string $bucket): string
    {
        return $this->bucketStart($date, $bucket)->format('Y-m-d');
    }
}
