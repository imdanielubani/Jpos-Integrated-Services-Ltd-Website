<?php

/*
| Starting menus, imported once and edited from the dashboard afterwards.
| Each link is [label, route name, route parameters, note]. Top level main
| menu items and footer columns are system items: they can be renamed,
| hidden and reordered but not deleted.
*/

$cities = collect(config('jpos.locations'))
    ->map(fn (string $city, string $key): array => ["Stay in {$city}", 'apartments.index', ['location' => $key], null])
    ->values()->all();

return [
    'main' => [
        ['Apartments', 'apartments.index', [], null, [
            ['All apartments', 'apartments.index', [], 'Short lets and long stays'],
            ...$cities,
        ]],
        ['Spirits', 'spirits.index', [], null, [
            ['Our brands', 'spirits.brands', [], 'The full trade portfolio'],
            ['Request a quote', 'spirits.quote', [], null],
            ['Become a distributor', 'spirits.distributor', [], null],
            ['Open a trade account', 'spirits.trade', [], null],
        ]],
        ['Real Estate', 'real-estate.index', [], null, [
            ['All listings', 'real-estate.listings', [], 'Homes, land and commercial'],
            ['For sale', 'real-estate.listings', ['type' => 'sale'], null],
            ['For rent', 'real-estate.listings', ['type' => 'rent'], null],
            ['Land', 'real-estate.listings', ['type' => 'land'], null],
            ['List your property', 'real-estate.list', [], null],
        ]],
        ['About', 'about', [], null, []],
        ['Contact us', 'contact', [], null, []],
    ],
    'footer' => [
        'divisions' => ['Divisions', [
            ['Serviced Apartments', 'apartments.index', [], null],
            ['Premium Spirits', 'spirits.index', [], null],
            ['Real Estate', 'real-estate.index', [], null],
            ['List your property', 'real-estate.list', [], null],
            ['Trade account', 'spirits.trade', [], null],
        ]],
        'company' => ['Company', [
            ['About us', 'about', [], null],
            ['Insights', 'blog.index', [], null],
            ['FAQ', 'faq', [], null],
            ['Contact us', 'contact', [], null],
        ]],
    ],
];
