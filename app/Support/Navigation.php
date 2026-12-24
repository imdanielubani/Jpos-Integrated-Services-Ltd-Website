<?php

declare(strict_types=1);

namespace App\Support;

use App\Content\ApartmentRepository;
use App\Content\BrandRepository;
use App\Content\PropertyRepository;

/**
 * Primary site navigation shared by the header, mobile menu and footer.
 */
final class Navigation
{
    /**
     * @return list<array{label: string, route: string, active: string, count?: int, children: list<array{label: string, url: string, note?: string}>}>
     */
    public static function primary(): array
    {
        return [
            [
                'label' => 'Apartments',
                'route' => 'apartments.index',
                'active' => 'apartments.*',
                'count' => app(ApartmentRepository::class)->all()->count(),
                'children' => [
                    ['label' => 'All apartments', 'url' => route('apartments.index'), 'note' => 'Short lets and long stays'],
                    ...collect(config('jpos.locations'))
                        ->map(fn (string $city, string $key): array => [
                            'label' => "Stay in {$city}",
                            'url' => route('apartments.index', ['location' => $key]),
                        ])->values()->all(),
                ],
            ],
            [
                'label' => 'Spirits',
                'route' => 'spirits.index',
                'active' => 'spirits.*',
                'count' => app(BrandRepository::class)->all()->count(),
                'children' => [
                    ['label' => 'Our brands', 'url' => route('spirits.brands'), 'note' => 'The full trade portfolio'],
                    ['label' => 'Request a quote', 'url' => route('spirits.quote')],
                    ['label' => 'Become a distributor', 'url' => route('spirits.distributor')],
                    ['label' => 'Open a trade account', 'url' => route('spirits.trade')],
                ],
            ],
            [
                'label' => 'Real Estate',
                'route' => 'real-estate.index',
                'active' => 'real-estate.*',
                'count' => app(PropertyRepository::class)->all()->count(),
                'children' => [
                    ['label' => 'All listings', 'url' => route('real-estate.listings'), 'note' => 'Homes, land and commercial'],
                    ['label' => 'For sale', 'url' => route('real-estate.listings', ['type' => 'sale'])],
                    ['label' => 'For rent', 'url' => route('real-estate.listings', ['type' => 'rent'])],
                    ['label' => 'Land', 'url' => route('real-estate.listings', ['type' => 'land'])],
                    ['label' => 'List your property', 'url' => route('real-estate.list')],
                ],
            ],
            ['label' => 'About', 'route' => 'about', 'active' => 'about', 'children' => []],
            ['label' => 'Contact us', 'route' => 'contact', 'active' => 'contact', 'children' => []],
        ];
    }
}
