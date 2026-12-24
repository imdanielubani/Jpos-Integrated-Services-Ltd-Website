<?php

declare(strict_types=1);

namespace App\Auth;

/**
 * Every permission in the dashboard and the roles that hold them. Every
 * administration route and action checks one of these on the server;
 * hiding a button is never the only protection.
 */
final class Permissions
{
    public const SUPER_ADMIN = 'Super Admin';

    /** @return array<string, array<string, string>> module => [permission => description] */
    public static function modules(): array
    {
        return [
            'Dashboard' => [
                'dashboard.view' => 'See the overview',
                'analytics.view' => 'See analytics and reports',
            ],
            'Apartments' => [
                'apartments.view' => 'See apartments',
                'apartments.manage' => 'Create and edit apartments',
                'apartments.delete' => 'Delete apartments',
                'apartments.availability' => 'Block and free dates',
                'apartments.bookings' => 'Handle WhatsApp booking enquiries',
                'whatsapp.manage' => 'Change the WhatsApp booking number and messages',
            ],
            'Spirits' => [
                'spirits.view' => 'See brands',
                'spirits.manage' => 'Create and edit brands',
                'spirits.delete' => 'Delete brands',
                'spirits.trade' => 'Approve or reject trade accounts',
                'spirits.quotes' => 'Handle quote requests',
                'spirits.regulatory' => 'Edit regulatory and responsible drinking notices',
            ],
            'Real estate' => [
                'properties.view' => 'See property listings',
                'properties.manage' => 'Create and edit listings',
                'properties.delete' => 'Delete listings',
                'properties.submissions' => 'Review property submissions',
            ],
            'Leads' => [
                'leads.view' => 'See enquiries',
                'leads.manage' => 'Update, assign and add notes to enquiries',
                'leads.export' => 'Export enquiries',
            ],
            'Content' => [
                'content.manage' => 'Edit homepage sections, pages and navigation',
                'insights.manage' => 'Write and publish insights',
                'faqs.manage' => 'Edit FAQs',
                'testimonials.manage' => 'Edit testimonials',
                'legal.manage' => 'Edit the privacy policy and terms',
                'media.manage' => 'Upload and manage media',
                'branding.manage' => 'Change logos, colours and banners',
            ],
            'Emails' => [
                'emails.manage' => 'Edit email templates',
                'emails.logs' => 'See email delivery logs',
            ],
            'System' => [
                'settings.manage' => 'Change website settings',
                'users.manage' => 'Invite and manage administrators',
                'roles.manage' => 'Change roles and permissions',
                'audit.view' => 'See the audit log',
                'backups.manage' => 'Create and download backups',
            ],
        ];
    }

    /** @return list<string> */
    public static function all(): array
    {
        return collect(self::modules())->flatMap(fn (array $items): array => array_keys($items))->values()->all();
    }

    /** @return array<string, list<string>> role => permissions. The Super Admin holds every permission. */
    public static function roles(): array
    {
        $content = ['content.manage', 'insights.manage', 'faqs.manage', 'testimonials.manage', 'media.manage'];

        return [
            self::SUPER_ADMIN => self::all(),
            'Apartments Manager' => [
                'dashboard.view', 'analytics.view', 'apartments.view', 'apartments.manage', 'apartments.availability',
                'apartments.bookings', 'whatsapp.manage', 'leads.view', 'leads.manage', 'media.manage',
            ],
            'Spirits Manager' => [
                'dashboard.view', 'analytics.view', 'spirits.view', 'spirits.manage', 'spirits.trade', 'spirits.quotes',
                'spirits.regulatory', 'leads.view', 'leads.manage', 'media.manage',
            ],
            'Property Manager' => [
                'dashboard.view', 'analytics.view', 'properties.view', 'properties.manage', 'properties.submissions',
                'leads.view', 'leads.manage', 'media.manage',
            ],
            'Content Editor' => ['dashboard.view', ...$content],
        ];
    }
}
