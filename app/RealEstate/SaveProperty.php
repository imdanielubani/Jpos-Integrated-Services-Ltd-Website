<?php

declare(strict_types=1);

namespace App\RealEstate;

use App\Audit\Audit;
use App\Models\Property;
use App\Support\TextList;
use Illuminate\Support\Facades\DB;

final class SaveProperty
{
    /** @param array<string, mixed> $data validated form input */
    public function __invoke(Property $property, array $data): Property
    {
        return DB::transaction(function () use ($property, $data): Property {
            $creating = ! $property->exists;
            $property->fill([
                ...collect($data)->except(['photos', 'description', 'features'])->all(),
                'city' => config("jpos.locations.{$data['city_key']}"),
                'description' => TextList::paragraphs($data['description']),
                'features' => TextList::lines($data['features'] ?? ''),
                'sort_order' => $data['sort_order'] ?? 0,
                'listed_at' => $data['listed_at'] ?? ($property->listed_at?->format('Y-m-d') ?? now()->format('Y-m-d')),
            ]);
            Audit::save('properties', $property, ($creating ? 'Created ' : 'Updated ').$property->title);

            $before = $property->images()->orderBy('sort_order')->get(['src', 'alt'])->toArray();
            $after = collect($data['photos'] ?? [])->values()->map(fn (array $p): array => ['src' => $p['src'], 'alt' => $p['alt']])->all();
            if ($before !== $after) {
                $property->images()->delete();
                $property->images()->createMany(collect($after)->map(fn (array $p, int $i): array => [...$p, 'sort_order' => $i + 1])->all());
                Audit::record('photos_updated', 'properties', $property, "Updated photos of {$property->title}", ['photos' => $before], ['photos' => $after]);
            }

            return $property;
        });
    }
}
