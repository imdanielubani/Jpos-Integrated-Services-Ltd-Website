<?php

declare(strict_types=1);

namespace App\Apartments;

use App\Audit\Audit;
use App\Models\Apartment;
use App\Support\TextList;
use Illuminate\Support\Facades\DB;

/**
 * Saves an apartment from the dashboard form, photos included, and records
 * the change in the audit trail.
 */
final class SaveApartment
{
    /** @param array<string, mixed> $data validated form input */
    public function __invoke(Apartment $apartment, array $data): Apartment
    {
        return DB::transaction(function () use ($apartment, $data): Apartment {
            $creating = ! $apartment->exists;
            $apartment->fill([
                ...collect($data)->except(['photos', 'description', 'amenities', 'house_rules'])->all(),
                'city' => config("jpos.locations.{$data['city_key']}"),
                'description' => TextList::paragraphs($data['description']),
                'amenities' => TextList::lines($data['amenities'] ?? ''),
                'house_rules' => TextList::lines($data['house_rules'] ?? ''),
                'sort_order' => $data['sort_order'] ?? 0,
            ]);
            Audit::save('apartments', $apartment, ($creating ? 'Created ' : 'Updated ').$apartment->name);

            $photos = collect($data['photos'] ?? [])->values()->map(fn (array $photo, int $i): array => [
                'src' => $photo['src'], 'alt' => $photo['alt'], 'sort_order' => $i + 1,
            ]);
            $before = $apartment->images()->orderBy('sort_order')->get(['src', 'alt'])->toArray();
            $after = $photos->map(fn (array $p): array => ['src' => $p['src'], 'alt' => $p['alt']])->all();

            if ($before !== $after) {
                $apartment->images()->delete();
                $apartment->images()->createMany($photos->all());
                Audit::record('photos_updated', 'apartments', $apartment, "Updated photos of {$apartment->name}", ['photos' => $before], ['photos' => $after]);
            }

            return $apartment;
        });
    }
}
