<?php

/*
|--------------------------------------------------------------------------
| Serviced apartments
|--------------------------------------------------------------------------
|
| Photographs are company images of Jpos apartments in Abuja.
|
| Records marked 'sample' => true carry PREVIEW listing details (names,
| rates, room counts, house rules and blocked dates) that must be replaced
| with confirmed details from the apartments team before launch. Sample
| records are labelled on the website and excluded from structured data.
| See docs/client-content-checklist.md.
|
| Amounts are in naira. Weekly and monthly rates are totals for 7 and 30
| nights respectively.
|
*/

$photo = fn (string $src, string $alt): array => ['src' => "apartments/{$src}", 'alt' => $alt];

return [
    [
        'slug' => 'two-bedroom-duplex-abuja',
        'sample' => true,
        'featured' => true,
        'name' => 'Two-Bedroom Duplex',
        'city_key' => 'abuja',
        'city' => 'Abuja',
        'area' => 'Abuja',
        'summary' => 'A double-height duplex with a sculptural green lounge, illuminated tree-canopy ceilings and two calm, beautifully lit bedrooms.',
        'description' => [
            'Arrive to a lounge that rises the full height of the home, anchored by a deep green modular sofa, original artwork and a feature pendant that sets the tone for the evening.',
            'Upstairs, an illuminated tree-canopy ceiling turns the landing into a quiet second living space with a games table. Both bedrooms are finished with warm feature lighting and blackout curtains for proper rest.',
            'Power is backed up around the clock, WiFi is fast enough for video calls, and smart TVs come ready with Netflix.',
        ],
        'bedrooms' => 2,
        'bathrooms' => 2,
        'max_guests' => 4,
        'key_amenity' => 'Double-height lounge',
        'amenities' => ['24/7 power backup', 'Free high-speed WiFi', 'Smart TVs with Netflix', 'Fully fitted kitchen', 'Air conditioning throughout', 'Washing machine', 'Upper lounge with games table', 'Dedicated parking'],
        'house_rules' => ['Check-in from 2:00 pm, check-out by 12:00 noon', 'No smoking indoors', 'No parties or events without prior approval', 'Valid government ID required for every adult guest', 'Quiet hours from 10:00 pm to 7:00 am'],
        'rates' => ['nightly' => 165000, 'weekly' => 1050000, 'monthly' => 3900000, 'cleaning_fee' => 15000, 'caution_deposit' => 100000],
        'unavailable' => [['from' => '+12 days', 'to' => '+15 days'], ['from' => '+30 days', 'to' => '+34 days']],
        'photos' => [
            $photo('living-room-green-lounge', 'Double-height lounge with a green modular sofa, abstract artwork and a geometric pendant light'),
            $photo('living-room-green-media-wall', 'Lounge seating facing a dark timber media wall with a wall-mounted television'),
            $photo('upper-lounge-skylight', 'Upper lounge beneath an illuminated tree-canopy ceiling, with a games table and glass balustrade'),
            $photo('stair-landing-skylight', 'Stair landing with sculpted wall panels and a tall indoor plant'),
            $photo('bedroom-slatted-headboard', 'Bedroom with a lit timber-slat headboard wall and crisp white bedding'),
            $photo('bedroom-sculpted-headboard', 'Bedroom with a sculpted upholstered headboard, pendant lamp and full-height curtains'),
        ],
    ],
    [
        'slug' => 'three-bedroom-residence-abuja',
        'sample' => true,
        'featured' => true,
        'name' => 'Three-Bedroom Residence',
        'city_key' => 'abuja',
        'city' => 'Abuja',
        'area' => 'Abuja',
        'summary' => 'A generous residence with a sculpted-wall living room, a glossy fitted kitchen and a principal suite with a glass-walled shower.',
        'description' => [
            'The living room is built for gathering: a wide modular sofa, a classic lounge chair and textured wall panels washed in warm cove lighting.',
            'The kitchen is fully fitted with integrated oven, hob, extractor and washing machine, so longer stays feel like home from the first evening.',
            'The principal bedroom opens onto a glass-walled en-suite shower, while a burgundy guest suite offers a richer, cocooning mood.',
        ],
        'bedrooms' => 3,
        'bathrooms' => 3,
        'max_guests' => 6,
        'key_amenity' => 'Glass-walled en-suite',
        'amenities' => ['24/7 power backup', 'Free high-speed WiFi', 'Smart TVs with Netflix', 'Fully fitted kitchen', 'Washing machine', 'Air conditioning throughout', 'Walk-in showers', 'Dedicated parking'],
        'house_rules' => ['Check-in from 2:00 pm, check-out by 12:00 noon', 'No smoking indoors', 'No parties or events without prior approval', 'Valid government ID required for every adult guest', 'Quiet hours from 10:00 pm to 7:00 am'],
        'rates' => ['nightly' => 220000, 'weekly' => 1400000, 'monthly' => 5200000, 'cleaning_fee' => 20000, 'caution_deposit' => 150000],
        'unavailable' => [['from' => '+5 days', 'to' => '+8 days'], ['from' => '+21 days', 'to' => '+27 days']],
        'photos' => [
            $photo('living-room-grey-lounge', 'Living room with a grey modular sofa, leather lounge chair and gold abstract artwork'),
            $photo('living-room-media-wall', 'Living room with a stone-effect media wall, display shelving and soft grey seating'),
            $photo('kitchen-gloss', 'Fitted kitchen with gloss white cabinetry, black stone splashback and integrated appliances'),
            $photo('bedroom-glass-ensuite', 'Bedroom opening onto a glass-walled en-suite shower'),
            $photo('bathroom-walk-in-shower', 'Bathroom with a walk-in glass shower, vessel basin and timber vanity'),
            $photo('bedroom-burgundy-suite', 'Guest bedroom with a burgundy upholstered bed and warm wall panelling'),
        ],
    ],
    [
        'slug' => 'one-bedroom-suite-abuja',
        'sample' => true,
        'featured' => true,
        'name' => 'One-Bedroom Suite',
        'city_key' => 'abuja',
        'city' => 'Abuja',
        'area' => 'Abuja',
        'summary' => 'A refined suite for one or two guests, with a rich burgundy bedroom, a dining nook and a lit walk-in wardrobe.',
        'description' => [
            'Designed for business travellers and couples, the suite pairs a deeply comfortable burgundy bed with soft panelled walls and layered lighting.',
            'A compact dining nook and kitchenette counter make working breakfasts easy, and the lit wardrobe keeps a longer stay organised.',
        ],
        'bedrooms' => 1,
        'bathrooms' => 1,
        'max_guests' => 2,
        'key_amenity' => 'Walk-in wardrobe',
        'amenities' => ['24/7 power backup', 'Free high-speed WiFi', 'Smart TV with Netflix', 'Kitchenette', 'Air conditioning', 'Walk-in shower', 'Workspace'],
        'house_rules' => ['Check-in from 2:00 pm, check-out by 12:00 noon', 'No smoking indoors', 'Maximum of two guests', 'Valid government ID required for every adult guest'],
        'rates' => ['nightly' => 95000, 'weekly' => 600000, 'monthly' => 2250000, 'cleaning_fee' => 10000, 'caution_deposit' => 50000],
        'unavailable' => [['from' => '+3 days', 'to' => '+5 days']],
        'photos' => [
            $photo('bedroom-burgundy-suite', 'Bedroom with a burgundy upholstered bed, white bedding and warm wall panelling'),
            $photo('dining-nook', 'Dining nook with a round black table, rattan chairs and a kitchenette counter'),
            $photo('hallway-wardrobe', 'Hallway with a lit wardrobe, timber media unit and glass shower beyond'),
            $photo('bathroom-walk-in-shower', 'Bathroom with a walk-in glass shower and vessel basin'),
        ],
    ],
];
