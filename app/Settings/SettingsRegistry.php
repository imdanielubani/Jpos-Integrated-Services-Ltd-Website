<?php

declare(strict_types=1);

namespace App\Settings;

/**
 * Every website setting an administrator may change, grouped by screen.
 * Keys mirror config('jpos.*'). Anything not listed here, such as the
 * private admin address or mail passwords, can never be changed from the
 * dashboard.
 */
final class SettingsRegistry
{
    /**
     * @return array<string, array{label: string, permission: string, fields: array<string, array{label: string, type: string, rules: array, help?: string}>}>
     */
    public static function groups(): array
    {
        return [
            'company' => [
                'label' => 'Company',
                'permission' => 'settings.manage',
                'fields' => [
                    'name' => ['label' => 'Company name', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
                    'short_name' => ['label' => 'Short name', 'type' => 'text', 'rules' => ['required', 'string', 'max:60']],
                    'tagline' => ['label' => 'Tagline', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:120']],
                    'description' => ['label' => 'Company description', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:400'], 'help' => 'Also the default description for search engines.'],
                    'copyright' => ['label' => 'Copyright text', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:160'], 'help' => 'Shown after the year in the footer. Leave empty to use the company name.'],
                ],
            ],
            'contact' => [
                'label' => 'Contact details',
                'permission' => 'settings.manage',
                'fields' => [
                    'contact.phone_primary' => ['label' => 'Main phone number', 'type' => 'tel', 'rules' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 ()]{7,30}$/']],
                    'contact.phone_secondary' => ['label' => 'Second phone number', 'type' => 'tel', 'rules' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9 ()]{7,30}$/']],
                    'contact.email' => ['label' => 'Company email', 'type' => 'email', 'rules' => ['required', 'email:rfc', 'max:190']],
                    'contact.email_bookings' => ['label' => 'Bookings email', 'type' => 'email', 'rules' => ['nullable', 'email:rfc', 'max:190']],
                    'contact.city' => ['label' => 'City', 'type' => 'text', 'rules' => ['required', 'string', 'max:80']],
                    'contact.address' => ['label' => 'Office address', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:300'], 'help' => 'Leave empty until the address is confirmed for publication.'],
                    'contact.hours' => ['label' => 'Business hours', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:160']],
                ],
            ],
            'social' => [
                'label' => 'Social media',
                'permission' => 'settings.manage',
                'fields' => [
                    'social.instagram' => ['label' => 'Instagram', 'type' => 'url', 'rules' => ['nullable', 'url:https', 'max:300']],
                    'social.threads' => ['label' => 'Threads', 'type' => 'url', 'rules' => ['nullable', 'url:https', 'max:300']],
                    'social.facebook' => ['label' => 'Facebook', 'type' => 'url', 'rules' => ['nullable', 'url:https', 'max:300']],
                    'social.linkedin' => ['label' => 'LinkedIn', 'type' => 'url', 'rules' => ['nullable', 'url:https', 'max:300']],
                    'social.tiktok' => ['label' => 'TikTok', 'type' => 'url', 'rules' => ['nullable', 'url:https', 'max:300']],
                ],
            ],
            'whatsapp' => [
                'label' => 'WhatsApp booking',
                'permission' => 'whatsapp.manage',
                'fields' => [
                    'whatsapp.number' => ['label' => 'WhatsApp number', 'type' => 'tel', 'rules' => ['required', 'regex:/^[1-9][0-9]{7,14}$/'], 'help' => 'International format with no plus sign or spaces, for example 2347078865198.'],
                    'whatsapp.greeting' => ['label' => 'General message', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:300'], 'help' => 'Used by WhatsApp links around the site. :page is replaced with the page name.'],
                    'whatsapp.booking_message' => ['label' => 'Booking message', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:500', 'regex:/\{apartment\}/'], 'help' => 'Placeholders: {apartment}, {stay}, {guests}, {estimate}, {question}. {apartment} is required.'],
                    'apartments.direct_booking_incentive' => ['label' => 'Book direct line', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:200'], 'help' => 'Shown above the featured apartments on the homepage.'],
                ],
            ],
            'spirits' => [
                'label' => 'Spirits notices',
                'permission' => 'spirits.regulatory',
                'fields' => [
                    'spirits.responsible_drinking' => ['label' => 'Responsible drinking line', 'type' => 'text', 'rules' => ['required', 'string', 'max:200']],
                    'spirits.trade_notice' => ['label' => 'Trade only notice', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:300']],
                    'spirits.regulatory_notice' => ['label' => 'Regulatory registration text', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:300'], 'help' => 'For example registration numbers, once supplied and confirmed.'],
                ],
            ],
            'seo' => [
                'label' => 'Search and analytics',
                'permission' => 'settings.manage',
                'fields' => [
                    'seo.google_analytics_id' => ['label' => 'Google Analytics measurement ID', 'type' => 'text', 'rules' => ['nullable', 'regex:/^G-[A-Z0-9]{4,12}$/'], 'help' => 'Loaded only for visitors who accept all cookies.'],
                    'seo.search_console_verification' => ['label' => 'Search Console verification code', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:120', 'regex:/^[A-Za-z0-9_-]+$/']],
                ],
            ],
            'email' => [
                'label' => 'Email delivery',
                'permission' => 'settings.manage',
                'fields' => [
                    'mail.from_name' => ['label' => 'Sender name', 'type' => 'text', 'rules' => ['required', 'string', 'max:80']],
                    'mail.reply_to' => ['label' => 'Reply to address', 'type' => 'email', 'rules' => ['nullable', 'email:rfc', 'max:190']],
                    'mail.notify_apartments' => ['label' => 'Apartment enquiries go to', 'type' => 'email', 'rules' => ['nullable', 'email:rfc', 'max:190']],
                    'mail.notify_spirits' => ['label' => 'Spirits enquiries go to', 'type' => 'email', 'rules' => ['nullable', 'email:rfc', 'max:190']],
                    'mail.notify_real_estate' => ['label' => 'Property enquiries go to', 'type' => 'email', 'rules' => ['nullable', 'email:rfc', 'max:190']],
                    'mail.notify_general' => ['label' => 'General messages go to', 'type' => 'email', 'rules' => ['nullable', 'email:rfc', 'max:190']],
                    'mail.color_background' => ['label' => 'Email page colour', 'type' => 'color', 'rules' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'], 'help' => 'Behind the logo and around the message.'],
                    'mail.color_accent' => ['label' => 'Email accent colour', 'type' => 'color', 'rules' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'], 'help' => 'The stripe under the banner, links and buttons.'],
                    'mail.color_footer' => ['label' => 'Email footer colour', 'type' => 'color', 'rules' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'], 'help' => 'The block with the company details. Text colours adjust automatically so they stay readable.'],
                ],
            ],
        ];
    }

    /** @return list<string> */
    public static function keys(): array
    {
        return collect(self::groups())->flatMap(fn (array $group): array => array_keys($group['fields']))->values()->all();
    }

    public static function isAllowed(string $key): bool
    {
        return in_array($key, self::keys(), true) || str_starts_with($key, 'branding.');
    }
}
