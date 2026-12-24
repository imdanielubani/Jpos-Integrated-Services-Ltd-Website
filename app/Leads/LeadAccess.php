<?php

declare(strict_types=1);

namespace App\Leads;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Which enquiries an administrator may see. Managers see their own
 * division plus general messages; a Super Admin sees everything.
 */
final class LeadAccess
{
    /** The permission that marks someone as handling a division. */
    public const DIVISION_PERMISSIONS = [
        'apartments' => 'apartments.bookings',
        'spirits' => 'spirits.view',
        'real_estate' => 'properties.view',
        'general' => 'leads.view',
    ];

    /** @return list<string> */
    public static function divisions(User $user): array
    {
        if (! $user->can('leads.view')) {
            return [];
        }

        return collect(self::DIVISION_PERMISSIONS)
            ->filter(fn (string $permission): bool => $user->can($permission))
            ->keys()->values()->all();
    }

    public static function scope(Builder $query, User $user): Builder
    {
        return $query->whereIn('division', self::divisions($user));
    }

    public static function canSee(User $user, Lead $lead): bool
    {
        return in_array($lead->division, self::divisions($user), true);
    }
}
