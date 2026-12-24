<?php

declare(strict_types=1);

namespace App\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Route;

/**
 * The module tabs along the top of the dashboard. A tab appears only when
 * its page exists and the signed in administrator holds one of its
 * permissions; the routes check the same permissions again on the server.
 */
final class AdminNavigation
{
    /** @return list<array{key: string, label: string, route: string, permissions: list<string>}> */
    public static function tabs(): array
    {
        return [
            ['key' => 'overview', 'label' => 'Overview', 'route' => 'admin.dashboard', 'permissions' => ['dashboard.view']],
            ['key' => 'apartments', 'label' => 'Apartments', 'route' => 'admin.apartments.index', 'permissions' => ['apartments.view', 'apartments.bookings']],
            ['key' => 'spirits', 'label' => 'Spirits', 'route' => 'admin.spirits.index', 'permissions' => ['spirits.view', 'spirits.trade', 'spirits.quotes']],
            ['key' => 'real-estate', 'label' => 'Real estate', 'route' => 'admin.properties.index', 'permissions' => ['properties.view', 'properties.submissions']],
            ['key' => 'leads', 'label' => 'Leads', 'route' => 'admin.leads.index', 'permissions' => ['leads.view']],
            ['key' => 'content', 'label' => 'Content', 'route' => 'admin.content.index', 'permissions' => ['content.manage', 'insights.manage', 'faqs.manage', 'testimonials.manage', 'legal.manage', 'media.manage', 'branding.manage']],
            ['key' => 'emails', 'label' => 'Emails', 'route' => 'admin.emails.index', 'permissions' => ['emails.manage', 'emails.logs']],
            ['key' => 'settings', 'label' => 'Settings', 'route' => 'admin.settings.index', 'permissions' => ['settings.manage', 'whatsapp.manage', 'users.manage', 'roles.manage', 'audit.view', 'backups.manage']],
        ];
    }

    /** @return list<array{key: string, label: string, url: string}> */
    public static function for(User $user): array
    {
        return collect(self::tabs())
            ->filter(fn (array $tab): bool => Route::has($tab['route']) && $user->canAny($tab['permissions']))
            ->map(fn (array $tab): array => ['key' => $tab['key'], 'label' => $tab['label'], 'url' => route($tab['route'])])
            ->values()
            ->all();
    }
}
