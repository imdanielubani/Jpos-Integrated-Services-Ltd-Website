<?php

declare(strict_types=1);

namespace App\Content;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

final class ApartmentRepository extends ContentRepository
{
    protected function source(): string
    {
        return 'apartments';
    }

    /**
     * Filter apartments by location, guest count and bedroom count.
     *
     * Availability for the requested dates is confirmed by the booking
     * engine in the backend phase; the frontend only filters on capacity.
     *
     * @return Collection<int, Fluent>
     */
    public function search(ApartmentSearch $search): Collection
    {
        $results = $this->all()
            ->when($search->location !== null, fn (Collection $items): Collection => $items
                ->filter(fn (Fluent $apartment): bool => $apartment->city_key === $search->location))
            ->when($search->guests !== null, fn (Collection $items): Collection => $items
                ->filter(fn (Fluent $apartment): bool => $apartment->max_guests === null || $apartment->max_guests >= $search->guests))
            ->when($search->bedrooms !== null, fn (Collection $items): Collection => $items
                ->filter(fn (Fluent $apartment): bool => $apartment->bedrooms === null || $apartment->bedrooms >= $search->bedrooms))
            ->when($search->nights() !== null, fn (Collection $items): Collection => $items
                ->filter(fn (Fluent $apartment): bool => $this->isAvailable($apartment, $search->checkin, $search->checkout)));

        $nightly = fn (Fluent $apartment): float => (float) ($apartment->rates['nightly'] ?? PHP_INT_MAX);

        $sorted = match ($search->sort) {
            'price-asc' => $results->sortBy($nightly),
            'price-desc' => $results->sortByDesc($nightly),
            default => $results,
        };

        return $sorted->values();
    }

    /**
     * Blocked date ranges as absolute dates. The data file may store them
     * relative to today ("+12 days") while the booking backend is built.
     *
     * @return list<array{from: CarbonImmutable, to: CarbonImmutable}>
     */
    public function blockedRanges(Fluent $apartment): array
    {
        $today = CarbonImmutable::today();

        return collect($apartment->unavailable ?? [])
            ->map(fn (array $range): array => [
                'from' => $today->modify($range['from'])->startOfDay(),
                'to' => $today->modify($range['to'])->startOfDay(),
            ])
            ->values()
            ->all();
    }

    /**
     * Whether every night from check-in up to (not including) check-out is free.
     * A blocked range covers the nights from its "from" date to its "to" date.
     */
    public function isAvailable(Fluent $apartment, CarbonImmutable $checkin, CarbonImmutable $checkout): bool
    {
        foreach ($this->blockedRanges($apartment) as $range) {
            if ($checkin->lte($range['to']) && $checkout->gt($range['from'])) {
                return false;
            }
        }

        return true;
    }

    protected function relatedness(Fluent $record, Fluent $other): int
    {
        return ($record->city_key === $other->city_key ? 2 : 0)
            + ($record->bedrooms !== null && $record->bedrooms === $other->bedrooms ? 1 : 0);
    }
}
