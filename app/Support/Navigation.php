<?php

declare(strict_types=1);

namespace App\Support;

use App\Content\ApartmentRepository;
use App\Content\BrandRepository;
use App\Content\PropertyRepository;
use App\Content\SiteMenus;

/**
 * Primary site navigation shared by the header and mobile menu, built from
 * the menu editors manage in the dashboard.
 */
final class Navigation
{
    /** Listing counts shown beside these top level items. */
    private const COUNTS = [
        'apartments.index' => ApartmentRepository::class,
        'spirits.index' => BrandRepository::class,
        'real-estate.index' => PropertyRepository::class,
    ];

    /**
     * @return list<array{label: string, url: string, active: ?string, count?: int, children: list<array{label: string, url: string, note?: ?string}>}>
     */
    public static function primary(): array
    {
        return collect(app(SiteMenus::class)->tree('main'))->map(function (array $item): array {
            $route = $item['route'];
            $counter = self::COUNTS[$route] ?? null;

            return [
                'label' => $item['label'],
                'url' => $item['url'],
                // apartments.index highlights every apartments.* page.
                'active' => $route ? (str_contains($route, '.') ? strtok($route, '.').'.*' : $route) : null,
                'count' => $counter ? app($counter)->all()->count() : null,
                'children' => $item['children'],
            ];
        })->all();
    }

    /** @return array<string, array{label: string, children: list<array{label: string, url: string}>}> footer columns by key */
    public static function footer(): array
    {
        return collect(app(SiteMenus::class)->tree('footer'))
            ->mapWithKeys(fn (array $group): array => [$group['group_key'] ?? $group['label'] => ['label' => $group['label'], 'children' => $group['children']]])
            ->all();
    }
}
