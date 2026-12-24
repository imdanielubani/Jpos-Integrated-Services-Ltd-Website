@php
    $name = e(config('jpos.name'));
    $email = e(config('jpos.contact.email'));
    $sections = [
        'about' => ['About these terms', [
            "These terms apply when you use this website, operated by {$name}. By using the website you agree to them. If you do not agree, please do not use the website.",
        ]],
        'apartments' => ['Serviced apartment bookings', [
            [
                'A booking request sent through this website or by message is not a confirmed booking. A stay is confirmed only when our team confirms it to you directly and any payment we ask for has been received.',
                'Prices shown on the website are estimates. The final rate, any caution deposit and payment details are confirmed by our team before you pay.',
                'No payment is taken on this website.',
                'Guests must follow the house rules shown for each apartment. Valid identification may be required on arrival.',
            ],
        ]],
        'spirits' => ['Premium spirits', [
            [
                'Our spirits portfolio is supplied only to registered businesses. We do not sell or deliver to individual consumers.',
                'The spirits pages are for visitors aged '.e(config('jpos.spirits.minimum_age')).' and over.',
                'Product information is based on details published by each producer and may change. Pricing, availability and supply terms are agreed directly with each trade customer.',
            ],
        ]],
        'property' => ['Real estate', [
            [
                'Property information on this website is provided in good faith for general guidance and does not form an offer or contract.',
                'Buyers and tenants should inspect each property, review title documents with their own lawyer and carry out their own checks before making any payment.',
                'Owners who submit a property confirm that they have the right to offer it for sale or rent.',
            ],
        ]],
        'use' => ['Using the website', [
            [
                'Please provide accurate information in any form you send.',
                'Do not misuse the website, attempt to gain unauthorised access to it or interfere with its operation.',
                'Links to other websites are provided for convenience; we are not responsible for their content.',
            ],
        ]],
        'content' => ['Content and trademarks', [
            'The Jpos name, logo, text and photographs of our apartments belong to us. Product names and bottle images belong to their producers and are shown to present the brands we supply. Please do not copy content from this website without permission.',
        ]],
        'liability' => ['Liability', [
            'We work to keep the website accurate and available, but it is provided as it is. To the extent the law allows, we are not liable for losses arising from reliance on website content or from the website being unavailable. Nothing in these terms limits liability that cannot be limited by law.',
        ]],
        'law' => ['Governing law', [
            'These terms are governed by the laws of the Federal Republic of Nigeria.',
        ]],
        'contact' => ['Contact', [
            "Questions about these terms can be sent to <a href=\"mailto:{$email}\">{$email}</a>.",
        ]],
    ];
@endphp

@include('pages.legal._layout', [
    'title' => 'Terms and Conditions',
    'intro' => 'The terms that apply when you use this website, request a stay, ask for a trade quote or enquire about property.',
    'sections' => $sections,
])
