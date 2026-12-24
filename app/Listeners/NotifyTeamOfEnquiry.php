<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\BookingEnquiryReceived;
use App\Events\LeadReceived;
use App\Models\User;
use App\Notifications\NewEnquiry;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

/**
 * Sends a dashboard notification to every active administrator who
 * handles the enquiry's division.
 */
final class NotifyTeamOfEnquiry
{
    /** The permission that marks someone as handling a division's enquiries. */
    private const DIVISION_PERMISSIONS = [
        'apartments' => 'apartments.bookings',
        'spirits' => 'spirits.view',
        'real_estate' => 'properties.view',
        'general' => 'leads.manage',
    ];

    public function lead(LeadReceived $event): void
    {
        $lead = $event->lead;

        Notification::send($this->recipients($lead->division, 'leads.view'), new NewEnquiry(
            title: $lead->categoryLabel(),
            body: "{$lead->reference}: ".($lead->company ?: $lead->subject ?: 'New enquiry'),
            route: 'admin.leads.show',
            recordId: $lead->id,
            division: $lead->division,
        ));
    }

    public function booking(BookingEnquiryReceived $event): void
    {
        $enquiry = $event->enquiry;
        $stay = $enquiry->checkin ? $enquiry->checkin->format('j M').' to '.$enquiry->checkout?->format('j M') : 'dates not chosen';

        Notification::send($this->recipients('apartments', 'apartments.bookings'), new NewEnquiry(
            title: 'WhatsApp booking enquiry',
            body: "{$enquiry->reference}: {$enquiry->apartment_name}, {$stay}",
            route: 'admin.bookings.show',
            recordId: $enquiry->id,
            division: 'apartments',
        ));
    }

    /** @return Collection<int, User> */
    private function recipients(string $division, string $required): Collection
    {
        $permission = self::DIVISION_PERMISSIONS[$division] ?? 'leads.manage';

        return User::query()->where('is_active', true)->with('roles.permissions', 'permissions')->get()
            ->filter(fn (User $user): bool => $user->can($required) && $user->can($permission))
            ->values();
    }

    /** @return array<class-string, string> */
    public function subscribe(Dispatcher $events): array
    {
        return [
            LeadReceived::class => 'lead',
            BookingEnquiryReceived::class => 'booking',
        ];
    }
}
