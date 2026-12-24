<?php

/*
|--------------------------------------------------------------------------
| Company profile
|--------------------------------------------------------------------------
|
| Central company details used across the website. Values marked as
| "to confirm" in docs/client-content-checklist.md must be verified by
| Jpos Integrated Services LTD before launch. Environment variables allow
| the details to change on the server without a code release.
|
*/

return [

    'name' => 'Jpos Integrated Services LTD',
    'short_name' => 'Jpos Integrated',
    'tagline' => 'Your comfort, our priority.',

    'description' => 'Jpos Integrated Services LTD brings serviced apartments, premium spirits trade supply and real estate together under one trusted Nigerian brand.',

    'contact' => [
        'phone_primary' => env('JPOS_PHONE_PRIMARY', '+234 707 886 5198'),
        'phone_secondary' => env('JPOS_PHONE_SECONDARY', '+234 906 444 8610'),
        'email' => env('JPOS_EMAIL', 'jposintegrated@gmail.com'),
        'email_bookings' => env('JPOS_EMAIL_BOOKINGS', 'jposintegratedservices@gmail.com'),
        'city' => 'Abuja, Nigeria',
        // A street address will be published once confirmed by the company.
        'address' => env('JPOS_ADDRESS'),
        'hours' => env('JPOS_HOURS'),
    ],

    'whatsapp' => [
        // International format without "+" or spaces, as required by wa.me links.
        'number' => env('JPOS_WHATSAPP', '2347078865198'),
        'greeting' => 'Hello Jpos Integrated, I am contacting you from the :page page.',
    ],

    'social' => [
        'instagram' => 'https://www.instagram.com/jpos_apartments/',
        'threads' => 'https://www.threads.com/@jpos_apartments',
    ],

    'locations' => [
        'abuja' => 'Abuja',
        'lagos' => 'Lagos',
        'benin' => 'Benin City',
    ],

    'apartments' => [
        // Editable direct-booking incentive line shown on the homepage.
        'direct_booking_incentive' => env(
            'JPOS_DIRECT_BOOKING_LINE',
            'Book direct with Jpos for the most flexible terms and a personal welcome from our hosting team.'
        ),
        'max_guests' => 10,
        'currency' => 'NGN',
    ],

    'spirits' => [
        'minimum_age' => 18,
        'age_cookie' => 'jpos_age_verified',
        'age_cookie_days' => 30,
        'responsible_drinking' => 'Enjoy responsibly. Not for sale to persons under the age of 18.',
        'trade_notice' => 'Our spirits portfolio is supplied exclusively to registered businesses. We do not sell or deliver to individual consumers.',
        // Regulatory registration text (e.g. NAFDAC) is published once supplied by the company.
        'regulatory_notice' => env('JPOS_REGULATORY_NOTICE'),
        'partner' => 'Enstore Nigeria Limited',
    ],

    /*
    | Administration. The dashboard lives at a private address set only in
    | the server environment, never a guessable path such as /admin. When it
    | is not set, no administration or sign in routes are registered.
    */
    'admin' => [
        'path' => trim((string) env('JPOS_ADMIN_PATH'), '/'),
    ],

    'cookie_consent' => [
        'cookie' => 'jpos_cookie_consent',
        'days' => 180,
    ],

    /*
    | Preview mode: while the backend is being built, forms validate input but
    | nothing is stored or sent. Visitors are told this clearly and offered a
    | direct contact route instead.
    */
    // Date the privacy policy and terms were last revised.
    'legal_updated' => '2026-12-24',

    'preview_mode' => env('JPOS_PREVIEW_MODE', true),

];
