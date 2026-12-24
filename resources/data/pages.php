<?php

/*
|--------------------------------------------------------------------------
| Editable page content
|--------------------------------------------------------------------------
|
| Every public page, its sections and the wording, pictures and video an
| editor may change in Content → Pages. The second value of each field is
| the wording the website uses until something else is published, so a
| field left empty never leaves a page blank.
|
| Field: [label, default, type]. Types: text (default), textarea, image
| (['src' => stem, 'alt' => description]), video (a file path or empty for
| none) and group (a heading in the editor only).
|
| {min_age} and {partner} are replaced with the age limit and the spirits
| partner from Settings.
|
| "route" is the page visitors see; "seo" adds a search result title and
| description to the page. On the homepage, sections may be hidden and
| reordered, except those marked fixed.
|
*/

$header = fn (string $eyebrow, string $title, string $intro, string $image, string $alt = ''): array => [
    'eyebrow' => ['Small line above the heading', $eyebrow],
    'title' => ['Heading', $title],
    'intro' => ['Introduction', $intro, 'textarea'],
    'image' => ['Banner picture', ['src' => $image, 'alt' => $alt ?: 'Banner picture'], 'image'],
];

$card = fn (int $n, string $title, string $text): array => [
    "item{$n}_title" => ["Item {$n} title", $title],
    "item{$n}_text" => ["Item {$n} text", $text, 'textarea'],
];

return [
    'home' => [
        'label' => 'Homepage',
        'route' => 'home',
        'reorder' => true,
        'sections' => [
            'hero' => ['label' => 'Hero', 'fixed' => true, 'fields' => [
                'eyebrow' => ['Small line above the heading', 'Jpos Apartments · Abuja · Lagos · Benin City'],
                'title_lead' => ['Heading, first part (shown lighter)', 'Serviced apartments,'],
                'title' => ['Heading, second part', 'curated for the way you stay.'],
                'intro' => ['Introduction', 'Fully furnished homes with 24/7 power, fast WiFi and a hosting team that answers. Stay for a weekend, a month or longer.', 'textarea'],
                'primary_button' => ['Main button', 'View apartments'],
                'whatsapp_button' => ['WhatsApp button', 'Book on WhatsApp'],
                'image' => ['Background picture (also shown while the video loads)', ['src' => 'apartments/hero-grey-lounge-wide', 'alt' => 'Living room in a Jpos serviced apartment in Abuja, with a modular grey sofa, sculpted wall panels and warm cove lighting'], 'image'],
                'video' => ['Background video', 'videos/jpos-apartment-walkthrough.mp4', 'video'],
            ]],
            'divisions' => ['label' => 'Three divisions', 'fields' => [
                'eyebrow' => ['Small line above the heading', 'Three divisions, one standard'],
                'title' => ['Heading', 'Where you stay, what you serve and where you invest.'],
                'intro' => ['Introduction', 'Jpos Integrated Services brings hospitality, trade supply and property under one name, so the care you find in our apartments carries through everything we do.', 'textarea'],
                '_apartments' => ['Card 1: Serviced apartments', null, 'group'],
                'apartments_label' => ['Label', '01 · Serviced Apartments'],
                'apartments_title' => ['Heading', 'Short lets and long stays, hosted properly.'],
                'apartments_text' => ['Text', 'Finished homes in Abuja, Lagos and Benin City with dependable power, fast WiFi and a team on hand from arrival to departure.', 'textarea'],
                'apartments_link' => ['Link text', 'Explore apartments'],
                'apartments_image' => ['Picture', ['src' => 'apartments/living-room-green-lounge', 'alt' => 'Full height lounge with a green modular sofa and staircase in a Jpos duplex apartment'], 'image'],
                '_spirits' => ['Card 2: Premium spirits', null, 'group'],
                'spirits_label' => ['Label', '02 · Premium Spirits'],
                'spirits_badge' => ['Badge', 'Trade · 18+'],
                'spirits_title' => ['Heading', 'A considered portfolio for the hospitality trade.'],
                'spirits_text' => ['Text', 'Ten international brands supplied to hotels, restaurants, bars and retailers. Strictly business to business.', 'textarea'],
                'spirits_link' => ['Link text', 'Enter the trade portfolio'],
                'spirits_image' => ['Picture', ['src' => 'spirits/band-teeling-bar', 'alt' => 'A bar shelf of premium spirits'], 'image'],
                '_property' => ['Card 3: Real estate', null, 'group'],
                'property_label' => ['Label', '03 · Real Estate'],
                'property_badge' => ['Badge', 'Buy · Rent · List'],
                'property_title' => ['Heading', 'Buy, rent, sell or list with confidence.'],
                'property_text' => ['Text', 'Homes, land and commercial property, with title details and a direct line to our team.', 'textarea'],
                'property_link' => ['Link text', 'View property'],
                'property_image' => ['Picture', ['src' => 'real-estate/for-sale-abuja-tower', 'alt' => 'Residential tower in Abuja'], 'image'],
            ]],
            'featured-apartments' => ['label' => 'Featured apartments', 'fields' => [
                'eyebrow' => ['Small line above the heading', 'Featured apartments'],
                'title' => ['Heading', 'Homes our guests return to.'],
                'button' => ['Button', 'View all apartments'],
            ]],
            'spirits-band' => ['label' => 'Premium spirits', 'fields' => [
                'eyebrow' => ['Small line above the heading', 'Premium Spirits · Trade only'],
                'title' => ['Heading', 'A portfolio poured with intent.'],
                'intro' => ['Introduction', 'Cognac, Champagne, tequila, mezcal, vodka and Irish whiskey, selected for the hotels, restaurants, bars and retailers we supply across Nigeria.', 'textarea'],
                'quote_button' => ['Quote button', 'Request a quote'],
                'distributor_button' => ['Distributor button', 'Become a distributor'],
                'age_title' => ['Age question (before the bottles are shown)', 'Please confirm you are {min_age} or over to view our spirits portfolio.'],
            ]],
            'real-estate' => ['label' => 'Real estate', 'fields' => [
                'eyebrow' => ['Small line above the heading', 'Real Estate'],
                'title' => ['Heading', 'Buy, rent or invest with people who know the ground.'],
                'intro' => ['Introduction', 'Homes, land and commercial space for sale and rent. Tell us what you need and our team will match you with the right property.', 'textarea'],
                '_types' => ['Property types (shown until listings are featured)', null, 'group'],
                'sale_image' => ['For sale: picture', ['src' => 'real-estate/for-sale-abuja-tower', 'alt' => 'Residential tower with curved balconies in Abuja'], 'image'],
                'sale_text' => ['For sale: text', 'Homes and apartments to own, from city flats to family houses.'],
                'rent_image' => ['For rent: picture', ['src' => 'real-estate/for-rent-apartment-block', 'alt' => 'Apartment block with red balconies under a blue sky'], 'image'],
                'rent_text' => ['For rent: text', 'Long let homes and apartments, with clear lease terms.'],
                'land_image' => ['Land: picture', ['src' => 'real-estate/land-estate-plots', 'alt' => 'Aerial view of laid out plots and access roads in a new estate'], 'image'],
                'land_text' => ['Land: text', 'Plots for building or investment, with title details shared on enquiry.'],
                'commercial_image' => ['Commercial: picture', ['src' => 'real-estate/commercial-abuja-offices', 'alt' => 'Glass office buildings in Abuja beside a tree lined road'], 'image'],
                'commercial_text' => ['Commercial: text', 'Offices, shops and mixed use space for growing businesses.'],
                'offplan_image' => ['Off plan: picture', ['src' => 'real-estate/off-plan-modern-home', 'alt' => 'Design visual of a modern two storey home with grey and yellow walls'], 'image'],
                'offplan_text' => ['Off plan: text', 'New developments you can secure before completion.'],
                'photo_note' => ['Note under the pictures', 'Photographs show the kinds of property we handle and are not specific listings.'],
                '_owners' => ['Property owners strip', null, 'group'],
                'owners_eyebrow' => ['Small line', 'Property owners'],
                'owners_title' => ['Heading', 'Have a property to sell or let? List it with Jpos.'],
                'owners_button' => ['Main button', 'List your property'],
                'owners_browse' => ['Second button', 'Browse listings'],
            ]],
            'about' => ['label' => 'About and reviews', 'fields' => [
                'eyebrow' => ['Small line above the heading', 'About Jpos Integrated'],
                'title' => ['Heading', 'Your comfort, our priority.'],
                'intro' => ['Introduction', "Jpos Integrated Services LTD is an Abuja based company curating luxury experiences across hospitality, property and trade.\n\nWhether you are staying a few nights, stocking a bar or looking for land, you deal with one team that holds every part of the business to the same standard.", 'textarea'],
                'button' => ['Button', 'More about us'],
                'photo_main' => ['Large picture', ['src' => 'apartments/living-room-green-media-wall', 'alt' => 'Living room with a green media wall'], 'image'],
                'photo_small' => ['Small picture', ['src' => 'apartments/bedroom-sculpted-headboard', 'alt' => 'Bedroom with a sculpted headboard'], 'image'],
                'badge_title' => ['Badge heading', 'Abuja'],
                'badge_text' => ['Badge text', 'Home of Jpos Integrated Services'],
                '_services' => ['What we do', null, 'group'],
                ...$card(1, 'Hospitality', 'Serviced apartments in Abuja, Lagos and Benin City.'),
                ...$card(2, 'Real estate', 'Sales, rentals and land, with property owners listing through us.'),
                ...$card(3, 'Beverage supply', 'Premium spirits for the trade, supplied with Enstore Nigeria Limited.'),
                ...$card(4, 'Projects and procurement', 'Project management and procurement for clients who want it handled properly.'),
                '_instagram' => ['Instagram strip (shown until reviews are added)', null, 'group'],
                'instagram_eyebrow' => ['Small line', 'On Instagram'],
                'instagram_title' => ['Heading', 'See where our guests stay.'],
                'instagram_button' => ['Button', 'Follow @jpos_apartments'],
                'instagram1' => ['Photo 1', ['src' => 'apartments/living-room-media-wall', 'alt' => 'Living room with a media wall'], 'image'],
                'instagram2' => ['Photo 2', ['src' => 'apartments/bedroom-glass-ensuite', 'alt' => 'Bedroom with a glass ensuite'], 'image'],
                'instagram3' => ['Photo 3', ['src' => 'apartments/dining-nook', 'alt' => 'Dining nook'], 'image'],
                'instagram4' => ['Photo 4', ['src' => 'apartments/upper-lounge-skylight', 'alt' => 'Upper lounge under a skylight'], 'image'],
                'instagram5' => ['Photo 5', ['src' => 'apartments/bedroom-slatted-headboard', 'alt' => 'Bedroom with a slatted headboard'], 'image'],
                'reviews_eyebrow' => ['Reviews heading', 'In their words'],
            ]],
        ],
    ],

    'about' => [
        'label' => 'About us',
        'route' => 'about',
        'sections' => [
            'header' => ['label' => 'Page banner', 'fields' => $header('About Jpos Integrated', 'Your comfort, our priority.', 'Jpos Integrated Services LTD is an Abuja based company curating luxury experiences across hospitality, property and trade.', 'apartments/band-green-lounge-wide')],
            'story' => ['label' => 'Who we are', 'fields' => [
                'eyebrow' => ['Small line above the heading', 'Who we are'],
                'title' => ['Heading', 'One name behind three ways to live, trade and invest.'],
                'body' => ['Text (a blank line starts a new paragraph)', "We host guests in serviced apartments, supply premium spirits to the hospitality trade and help people buy, rent and list property. Alongside these, we manage projects and procurement for clients who want them handled properly.\n\nThe divisions are different, but the promise is the same: you deal with one team that holds every part of the business to the same standard, and that stays reachable from the first message to the last.", 'textarea'],
            ]],
            'divisions' => ['label' => 'Our divisions', 'fields' => [
                '_apartments' => ['Hospitality', null, 'group'],
                'apartments_eyebrow' => ['Label', 'Hospitality'],
                'apartments_title' => ['Heading', 'Jpos Apartments'],
                'apartments_text' => ['Text', 'Fully furnished serviced apartments for short lets and long stays, with 24/7 power backup, free WiFi and Netflix, hosted by a team that answers.', 'textarea'],
                'apartments_link' => ['Link text', 'View apartments'],
                'apartments_image' => ['Picture', ['src' => 'apartments/living-room-grey-lounge', 'alt' => 'Living room in a Jpos apartment'], 'image'],
                '_spirits' => ['Beverage supply', null, 'group'],
                'spirits_eyebrow' => ['Label', 'Beverage supply'],
                'spirits_title' => ['Heading', 'Premium Spirits'],
                'spirits_text' => ['Text', 'A trade only portfolio of cognac, Champagne, tequila, mezcal, vodka and Irish whiskey, supplied to businesses with {partner}.', 'textarea'],
                'spirits_link' => ['Link text', 'Explore the portfolio'],
                'spirits_image' => ['Picture', ['src' => 'spirits/band-teeling-bar', 'alt' => 'A bar shelf of premium spirits'], 'image'],
                '_property' => ['Property', null, 'group'],
                'property_eyebrow' => ['Label', 'Property'],
                'property_title' => ['Heading', 'Real Estate'],
                'property_text' => ['Text', 'Homes, land and commercial space to buy or rent, and a simple way for owners to list with us.', 'textarea'],
                'property_link' => ['Link text', 'Explore real estate'],
                'property_image' => ['Picture', ['src' => 'real-estate/commercial-abuja-offices', 'alt' => 'Office buildings in Abuja'], 'image'],
            ]],
            'values' => ['label' => 'How we work', 'fields' => [
                'eyebrow' => ['Small line above the heading', 'How we work'],
                'title' => ['Heading', 'What you can expect from us.'],
                ...$card(1, 'Comfort first', 'Every decision starts with how it feels for the guest, the buyer or the business we serve.'),
                ...$card(2, 'Straight answers', 'Clear rates on request, honest availability and documents before decisions.'),
                ...$card(3, 'One standard', 'The same care whether you are staying a night, stocking a bar or buying land.'),
                ...$card(4, 'Within reach', 'A real team on WhatsApp and phone, not a ticket queue.'),
                'contact_button' => ['Main button', 'Talk to us'],
                'instagram_button' => ['Instagram button', 'Follow on Instagram'],
            ]],
        ],
    ],

    'apartments.index' => [
        'label' => 'Apartments',
        'route' => 'apartments.index',
        'sections' => [
            'header' => ['label' => 'Page banner', 'fields' => $header('Jpos Apartments', 'Serviced apartments for short lets and long stays.', 'Fully furnished homes with 24/7 power backup, free WiFi and Netflix, hosted by a team that answers.', 'apartments/hero-grey-lounge-wide')],
            'perks' => ['label' => 'Why book direct', 'fields' => [
                ...$card(1, '24/7 power backup', 'Stay connected and comfortable through every outage.'),
                ...$card(2, 'Free WiFi', 'Included in every apartment.'),
                ...$card(3, 'Netflix ready', 'Settle in with your favourite shows.'),
                'item4_title' => ['Item 4 title (its text is the direct booking line in Settings)', 'Book direct'],
            ]],
        ],
    ],

    'spirits.index' => [
        'label' => 'Premium spirits',
        'route' => 'spirits.index',
        'sections' => [
            'header' => ['label' => 'Page banner', 'fields' => $header('Premium Spirits · Trade only', 'Spirits for the bars, hotels and shelves we supply.', 'A focused portfolio of cognac, Champagne, tequila, mezcal, vodka and Irish whiskey, supplied to businesses across Nigeria.', 'spirits/band-neft-pour')],
            'trade' => ['label' => 'How we work', 'fields' => [
                'eyebrow' => ['Small line above the heading', 'How we work'],
                'title' => ['Heading', 'Supplied to businesses, never sold to the public.'],
                'body' => ['Text (a blank line starts a new paragraph)', "Jpos Integrated works with {partner} to supply premium spirits to the trade. We do not sell to individual consumers, and there is no online checkout or public price list.\n\nHotels, restaurants, bars, lounges, retailers, event companies and distributors can request pricing, open a trade account or apply to distribute the portfolio. Our team replies with availability and terms for your business.", 'textarea'],
            ]],
            'portfolio' => ['label' => 'The portfolio', 'fields' => [
                'eyebrow' => ['Small line above the heading', 'The portfolio'],
                'link' => ['Catalogue link', 'Browse the catalogue'],
            ]],
            'supply' => ['label' => 'Who we supply', 'fields' => [
                'eyebrow' => ['Small line above the heading', 'Who we supply'],
                'title' => ['Heading', 'Built around the people who pour, stock and serve.'],
                ...$card(1, 'Hotels', 'Bar, minibar, banqueting and room service lists.'),
                ...$card(2, 'Restaurants and lounges', 'Back bar staples and premium bottle service.'),
                ...$card(3, 'Bars and clubs', 'Pouring spirits for cocktails and long serves.'),
                ...$card(4, 'Retailers', 'Supermarkets, wine shops and premium stores.'),
                ...$card(5, 'Events and caterers', 'Weddings, launches and corporate functions.'),
                ...$card(6, 'Distributors', 'Regional partners who carry the portfolio further.'),
            ]],
            'routes' => ['label' => 'Trade options (also on each brand page)', 'fields' => [
                'title' => ['Heading', 'Ready to stock the portfolio?'],
                ...$card(1, 'Request a quote', 'Tell us the brands, volumes and venue and our trade team will send pricing and supply terms.'),
                ...$card(2, 'Become a distributor', 'For established distributors and wholesalers who want to carry the portfolio in their region.'),
                ...$card(3, 'Open a trade account', 'For hotels, restaurants, bars and retailers who order regularly and want an account with us.'),
                'start' => ['Link text', 'Start'],
            ]],
        ],
    ],

    'spirits.brands' => [
        'label' => 'Spirits catalogue',
        'route' => 'spirits.brands',
        'sections' => [
            'header' => ['label' => 'Page banner', 'fields' => $header('Premium Spirits · Catalogue', 'The trade portfolio.', 'Every brand we supply, with its style and origin. Pricing and pack sizes are shared with trade buyers on request.', 'spirits/band-teeling-bar')],
        ],
    ],

    'spirits.forms' => [
        'label' => 'Spirits trade forms',
        'route' => 'spirits.quote',
        'seo' => false,
        'sections' => [
            'quote' => ['label' => 'Request a quote page', 'fields' => [
                ...$header('Premium Spirits · Trade quote', 'Request a trade quote.', 'Choose the brands you are interested in and tell us about your venue. We reply with pricing and supply terms.', 'spirits/band-neft-pour'),
                'submit' => ['Send button', 'Send quote request'],
            ]],
            'distributor' => ['label' => 'Become a distributor page', 'fields' => [
                ...$header('Premium Spirits · Distribution', 'Distribute the portfolio in your region.', 'For established distributors and wholesalers in Nigeria. Tell us about your company, your reach and the brands you already carry.', 'spirits/band-teeling-bar'),
                'submit' => ['Send button', 'Send application'],
            ]],
            'trade' => ['label' => 'Trade account page', 'fields' => [
                ...$header('Premium Spirits · Trade account', 'Open a trade account.', 'For hotels, restaurants, bars and retailers who order regularly. Once approved, your account makes repeat orders simpler.', 'spirits/band-neft-pour'),
                'submit' => ['Send button', 'Send application'],
            ]],
            'aside' => ['label' => 'Side boxes on all three forms', 'fields' => [
                'eyebrow' => ['Trade box: small line', 'Trade only'],
                'title' => ['Trade box: heading', 'We supply registered businesses, not individual buyers.'],
                'text' => ['Trade box: text', 'There is no online checkout or public price list. Our team replies with pricing, availability and terms for your business.', 'textarea'],
                'talk' => ['Contact box: small line', 'Prefer to talk?'],
                'whatsapp' => ['Contact box: WhatsApp link', 'WhatsApp our trade team'],
            ]],
        ],
    ],

    'spirits.age' => [
        'label' => 'Spirits age check',
        'route' => 'spirits.age',
        'seo' => false,
        'sections' => [
            'gate' => ['label' => 'Age question', 'fields' => [
                'eyebrow' => ['Small line above the heading', 'Premium Spirits · Trade only'],
                'title' => ['Heading', 'Are you {min_age} or over?'],
                'intro' => ['Introduction', 'Our spirits portfolio is for trade buyers of legal drinking age. Please confirm your age to continue.', 'textarea'],
                'yes' => ['Yes button', 'Yes, I am {min_age} or over'],
                'no' => ['No button', 'No, I am under {min_age}'],
                'image' => ['Background picture', ['src' => 'spirits/band-neft-pour', 'alt' => 'Spirits being poured'], 'image'],
            ]],
        ],
    ],

    'real-estate.index' => [
        'label' => 'Real estate',
        'route' => 'real-estate.index',
        'sections' => [
            'header' => ['label' => 'Page banner', 'fields' => [
                ...$header('Jpos Real Estate', 'Property in Abuja, handled with care from first viewing to final key.', 'Homes, land and commercial space to buy or rent, and a straightforward way for owners to list with us.', 'real-estate/band-aerial-neighbourhood'),
                'primary_button' => ['Main button', 'Browse listings'],
                'secondary_button' => ['Second button', 'List your property'],
            ]],
            'process' => ['label' => 'How we work', 'fields' => [
                'eyebrow' => ['Small line above the heading', 'How we work'],
                'title' => ['Heading', 'Clear steps, honest answers.'],
                ...$card(1, 'Tell us what you need', 'Budget, location, size and timing, for buying, renting or investing.'),
                ...$card(2, 'We shortlist and arrange viewings', 'Only properties that fit your brief, with viewings at times that suit you.'),
                ...$card(3, 'Documents before decisions', 'Title documents and terms are shared for you and your lawyer to review.'),
                ...$card(4, 'We stay with you to completion', 'From offer to handover, one team keeps the process moving.'),
            ]],
        ],
        'note' => 'The property types and owners strip on this page are edited in the Homepage, Real estate section.',
    ],

    'real-estate.listings' => [
        'label' => 'Property listings',
        'route' => 'real-estate.listings',
        'sections' => [
            'header' => ['label' => 'Page banner', 'fields' => $header('Jpos Real Estate', 'Property listings.', 'Homes, land and commercial space currently handled by our property team.', 'real-estate/for-rent-apartment-block')],
        ],
    ],

    'real-estate.list' => [
        'label' => 'List your property',
        'route' => 'real-estate.list',
        'sections' => [
            'header' => ['label' => 'Page banner', 'fields' => [
                ...$header('Jpos Real Estate · Property owners', 'List your property with Jpos.', 'Selling or letting a home, land or commercial space? Share the details and our property team will contact you to arrange a visit.', 'real-estate/band-aerial-neighbourhood'),
                'submit' => ['Send button', 'Send property details'],
            ]],
            'aside' => ['label' => 'Side boxes', 'fields' => [
                'steps_eyebrow' => ['Steps box: small line', 'What happens next'],
                'step1' => ['Step 1', 'We call you to talk through the property and your goals.'],
                'step2' => ['Step 2', 'We visit, review documents and agree how it will be marketed.'],
                'step3' => ['Step 3', 'Your listing goes live with photographs taken for it.'],
                'docs_eyebrow' => ['Documents box: small line', 'Photos and documents'],
                'docs_text' => ['Documents box: text', 'Please do not upload documents here. Our team will tell you how to share photographs and title documents securely once we have spoken.', 'textarea'],
                'whatsapp' => ['Documents box: WhatsApp link', 'WhatsApp the property team'],
            ]],
        ],
    ],

    'contact' => [
        'label' => 'Contact us',
        'route' => 'contact',
        'sections' => [
            'header' => ['label' => 'Page banner', 'fields' => [
                ...$header('Contact us', 'Talk to the Jpos team.', 'WhatsApp and phone are the quickest ways to reach us. You can also write to us below.', 'apartments/living-room-media-wall'),
                'submit' => ['Send button', 'Send message'],
            ]],
            'aside' => ['label' => 'Side boxes', 'fields' => [
                'fastest' => ['WhatsApp box: small line', 'Fastest reply'],
                'whatsapp' => ['WhatsApp box: link', 'WhatsApp us'],
            ]],
        ],
        'note' => 'Phone numbers, emails, address and hours come from Settings, Contact details.',
    ],

    'faq' => [
        'label' => 'FAQ',
        'route' => 'faq',
        'sections' => [
            'header' => ['label' => 'Page banner', 'fields' => $header('FAQ', 'Frequently asked questions.', 'Quick answers about staying with us, trading with our spirits division and working with us on property.', 'apartments/dining-nook')],
        ],
        'note' => 'The questions themselves are edited in Content, FAQs.',
    ],

    'blog.index' => [
        'label' => 'Insights',
        'route' => 'blog.index',
        'sections' => [
            'header' => ['label' => 'Page banner', 'fields' => [
                ...$header('Insights', 'Notes on staying, pouring and building well.', 'Practical guides from the Jpos team on serviced living, the hospitality trade and property.', 'apartments/band-skylight-wide'),
                'empty' => ['Text when there are no articles', 'New articles are on the way.'],
            ]],
        ],
        'note' => 'The articles themselves are edited in Content, Insights.',
    ],
];
