<?php

declare(strict_types=1);

namespace App\Content;

use App\Models\Property;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

final class PropertyRepository extends ContentRepository
{
    /** Listing categories, keyed as stored. */
    public const TYPES = [
        'sale' => 'For sale',
        'rent' => 'For rent',
        'land' => 'Land',
        'commercial' => 'Commercial',
        'off-plan' => 'Off plan',
    ];

    protected function source(): string
    {
        return 'properties';
    }

    protected function fetch(): array
    {
        return Property::published()
            ->with('images')
            ->orderBy('sort_order')->orderByDesc('listed_at')
            ->get()
            ->map(fn (Property $property): array => $property->toContent())
            ->all();
    }

    /**
     * @return Collection<int, Fluent>
     */
    public function filter(PropertyFilter $filter): Collection
    {
        $items = $this->all()
            ->when($filter->type !== null, fn (Collection $items): Collection => $items
                ->filter(fn (Fluent $property): bool => $property->type === $filter->type))
            ->when($filter->location !== null, fn (Collection $items): Collection => $items
                ->filter(fn (Fluent $property): bool => $property->city_key === $filter->location))
            ->when($filter->bedrooms !== null, fn (Collection $items): Collection => $items
                ->filter(fn (Fluent $property): bool => ($property->bedrooms ?? 0) >= $filter->bedrooms));

        $sorted = match ($filter->sort) {
            // Listings with the price on request sort after priced listings.
            'price-asc' => $items->sortBy(fn (Fluent $property): float => (float) ($property->price ?? PHP_FLOAT_MAX)),
            'price-desc' => $items->sortByDesc(fn (Fluent $property): float => (float) ($property->price ?? 0)),
            default => $items,
        };

        return $sorted->values();
    }

    protected function relatedness(Fluent $record, Fluent $other): int
    {
        return ($record->type === $other->type ? 2 : 0)
            + ($record->city_key === $other->city_key ? 1 : 0);
    }
}
