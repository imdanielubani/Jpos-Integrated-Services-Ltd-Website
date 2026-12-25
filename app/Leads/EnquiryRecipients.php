<?php

declare(strict_types=1);

namespace App\Leads;

use App\Models\User;
use Illuminate\Support\Collection;

/** The active administrators who handle a division's enquiries. */
final class EnquiryRecipients
{
    /** @return Collection<int, User> */
    public static function for(string $division, string $required): Collection
    {
        $permission = LeadAccess::DIVISION_PERMISSIONS[$division] ?? 'leads.manage';

        return User::query()->where('is_active', true)->with('roles.permissions', 'permissions')->get()
            ->filter(fn (User $user): bool => $user->can($required) && $user->can($permission))
            ->values();
    }

    /**
     * The personal addresses of those who asked for enquiry emails,
     * leaving out the division inbox so nobody gets the same email twice.
     *
     * @return list<string>
     */
    public static function emails(string $division, string $required, ?string $inbox): array
    {
        $inbox = mb_strtolower((string) $inbox);

        return self::for($division, $required)
            ->filter(fn (User $user): bool => $user->email_alerts && $user->email_verified_at !== null)
            ->map(fn (User $user): string => mb_strtolower($user->email))
            ->reject(fn (string $email): bool => $email === $inbox)
            ->unique()->values()->all();
    }
}
