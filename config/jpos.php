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

    // Footer copyright line after the year. Empty uses the company name.
    'copyright' => null,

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
        // Booking request sent from an apartment page. {apartment} is required;
        // {stay}, {guests}, {estimate} and {question} are filled in when known.
        'booking_message' => 'Hello Jpos, I would like to book the {apartment}{stay} for {guests}.{estimate}{question}',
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
    'seo' => [
        'google_analytics_id' => env('JPOS_GA_ID'),
        'search_console_verification' => env('JPOS_SEARCH_CONSOLE'),
    ],

    /*
    | Email delivery. The mail server and its password live only in the
    | server environment; these are the addresses the dashboard can change.
    */
    'mail' => [
        'from_name' => env('MAIL_FROM_NAME', 'Jpos Integrated'),
        // Where customers' replies go when the sender is a no reply mailbox.
        'reply_to' => env('MAIL_REPLY_TO_ADDRESS'),
        // Inbox for website enquiries when no division inbox is set in the dashboard.
        'team_inbox' => env('MAIL_TEAM_INBOX'),
        'notify_apartments' => null,
        'notify_spirits' => null,
        'notify_real_estate' => null,
        'notify_general' => null,
        // Email colours, changed in Settings → Email delivery.
        'color_background' => '#f3efe7',
        'color_accent' => '#c9a25a',
        'color_footer' => '#12171c',
    ],

    'admin' => [
        'path' => trim((string) env('JPOS_ADMIN_PATH'), '/'),
        // Dates and times in the dashboard are shown in Nigerian time.
        'timezone' => 'Africa/Lagos',
        // Recommended in production: every administrator must use two step sign in.
        // Local testing only: jpos:local-admin turns these into a Super Admin.
        // Ignored outside the local environment.
        'local_email' => env('LOCAL_ADMIN_EMAIL'),
        'local_password' => env('LOCAL_ADMIN_PASSWORD'),
        'local_name' => env('LOCAL_ADMIN_NAME'),
        // Live server: jpos:live-admin creates the first Super Admin from these.
        // Remove LIVE_ADMIN_PASSWORD from .env once the account exists.
        'live_email' => env('LIVE_ADMIN_EMAIL'),
        'live_password' => env('LIVE_ADMIN_PASSWORD'),
        'live_name' => env('LIVE_ADMIN_NAME'),
        'require_two_factor' => (bool) env('JPOS_REQUIRE_TWO_FACTOR', false),
    ],

    'queue_from_scheduler' => (bool) env('JPOS_QUEUE_FROM_SCHEDULER', true),

    'backups' => [
        // How many backups to keep in private storage; older ones are removed.
        'keep' => (int) env('JPOS_BACKUPS_KEEP', 14),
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
