@php
    $name = e(config('jpos.name'));
    $email = e(config('jpos.contact.email'));
    $mail = "<a href=\"mailto:{$email}\">{$email}</a>";
    $sections = [
        'who' => ['Who we are', [
            "{$name} (\"Jpos\", \"we\", \"us\") is the data controller for personal data collected through this website. We are based in ".e(config('jpos.contact.city')).'.',
            "If you have any question about this policy or your data, contact us at {$mail} or on ".e(config('jpos.contact.phone_primary')).'.',
        ]],
        'collect' => ['What we collect', [
            'We only collect what you choose to give us, and a small amount of technical information needed to run the website:',
            [
                '<strong>Enquiry and request details</strong>: your name, email, phone number and anything you write in a booking request, trade enquiry, property enquiry, property listing or contact form.',
                '<strong>Business details</strong> for trade forms: business name, type, city, registration number and order details.',
                '<strong>Technical data</strong>: server logs such as IP address, browser type and pages requested, kept for security and troubleshooting.',
            ],
            'We do not ask for payment card details, government identity numbers or documents on this website.',
        ]],
        'use' => ['How we use it', [
            [
                'To respond to your request and provide the service you ask for, such as confirming a stay, preparing a trade quote or arranging a property viewing.',
                'To keep the website secure, prevent spam and abuse, and fix problems.',
                'To meet legal and regulatory obligations, including age restrictions for our spirits pages.',
            ],
            'We do not sell your personal data and we do not use it for advertising profiles.',
        ]],
        'basis' => ['Lawful basis', [
            'Under the Nigeria Data Protection Act 2023 we rely on your consent, which you give when you submit a form; on taking steps at your request before entering into a contract; on our legitimate interest in running a secure website; and on legal obligation where it applies.',
        ]],
        'cookies' => ['Cookies', [
            'We use a small number of cookies that the website needs to work. We do not use advertising or tracking cookies.',
            [
                '<strong>Session and security cookies</strong> keep forms working and protect them against cross site request forgery.',
                '<strong>jpos_age_verified</strong> remembers that you confirmed you are '.e(config('jpos.spirits.minimum_age')).' or over, for '.e(config('jpos.spirits.age_cookie_days')).' days.',
                '<strong>jpos_cookie_consent</strong> remembers your cookie choice.',
            ],
        ]],
        'sharing' => ['Sharing', [
            'We share personal data only where needed to deliver what you asked for: with our own team, with trusted service providers who host and maintain this website, and with '.e(config('jpos.spirits.partner')).' for spirits trade enquiries. Each is required to protect your data.',
            'If you choose to contact us on WhatsApp, your messages are also handled under WhatsApp’s own terms and privacy policy.',
        ]],
        'retention' => ['How long we keep it', [
            'We keep enquiry details only for as long as needed to deal with your request and any follow up, and longer only where the law requires it, for example for tax or accounting records of completed stays and orders.',
        ]],
        'rights' => ['Your rights', [
            'You have the right to:',
            [
                'ask for a copy of the personal data we hold about you;',
                'ask us to correct or delete it;',
                'object to or restrict how we use it;',
                'withdraw your consent at any time;',
                'receive your data in a portable format;',
                'complain to the Nigeria Data Protection Commission.',
            ],
            "To use any of these rights, write to {$mail}. We may ask you to confirm your identity first.",
        ]],
        'security' => ['Security', [
            'The website is served over an encrypted connection, forms are protected against common attacks and access to enquiry data is limited to the people who need it. No system is completely secure, so please do not send sensitive documents through website forms.',
        ]],
        'children' => ['Children', [
            'This website is not intended for children. Our spirits pages are restricted to visitors aged '.e(config('jpos.spirits.minimum_age')).' and over.',
        ]],
        'changes' => ['Changes to this policy', [
            'We will update this page when our practices change. The date at the top shows when it was last revised.',
        ]],
    ];
@endphp

@include('pages.legal._layout', [
    'title' => 'Privacy Policy',
    'intro' => 'How we collect, use and protect your personal data, in line with the Nigeria Data Protection Act 2023.',
    'sections' => $sections,
])
