<?php

declare(strict_types=1);

namespace App\Content;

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
        return $this->all()
            ->when($search->location !== null, fn (Collection $items): Collection => $items
                ->filter(fn (Fluent $apartment): bool => $apartment->city_key === $search->location))
            ->when($search->guests !== null, fn (Collection $items): Collection => $items
                ->filter(fn (Fluent $apartment): bool => $apartment->max_guests === null || $apartment->max_guests >= $search->guests))
            ->when($search->bedrooms !== null, fn (Collection $items): Collection => $items
                ->filter(fn (Fluent $apartment): bool => $apartment->bedrooms === null || $apartment->bedrooms >= $search->bedrooms))
            ->values();
    }

    protected function relatedness(Fluent $record, Fluent $other): int
    {
        return ($record->city_key === $other->city_key ? 2 : 0)
            + ($record->bedrooms !== null && $record->bedrooms === $other->bedrooms ? 1 : 0);
    }
}
