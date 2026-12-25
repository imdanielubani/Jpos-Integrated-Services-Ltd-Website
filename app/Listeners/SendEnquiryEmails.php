<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\BookingEnquiryReceived;
use App\Events\LeadReceived;
use App\Events\TradeAccountDecided;
use App\Leads\EnquiryRecipients;
use App\Mail\Mailer;
use App\Models\Lead;
use Illuminate\Events\Dispatcher;

/**
 * Emails the right team inbox about each new enquiry, copies it to every
 * team member who handles that division and asked for enquiry emails, and
 * sends the visitor a confirmation. Templates are edited in the dashboard.
 */
final class SendEnquiryEmails
{
    /** Lead category => [team template, customer template]. */
    private const TEMPLATES = [
        'contact' => ['team_contact', 'customer_contact'],
        'quote' => ['team_quote', 'customer_quote'],
        'distributor' => ['team_distributor', 'customer_distributor'],
        'trade_account' => ['team_trade_account', 'customer_trade_account'],
        'property_enquiry' => ['team_property_enquiry', 'customer_property_enquiry'],
        'property_submission' => ['team_property_submission', 'customer_property_submission'],
    ];

    public function __construct(private readonly Mailer $mailer) {}

    public function lead(LeadReceived $event): void
    {
        $lead = $event->lead;
        [$team, $customer] = self::TEMPLATES[$lead->category] ?? [null, null];
        if (! $team) {
            return;
        }
        $values = $this->values($lead);

        $this->toTeam($team, $lead->division, 'leads.view', $values);
        $this->mailer->send($customer, $lead->email, $values);
    }

    public function booking(BookingEnquiryReceived $event): void
    {
        $enquiry = $event->enquiry;

        $this->toTeam('team_booking', 'apartments', 'apartments.bookings', [
            'reference' => $enquiry->reference,
            'apartment' => $enquiry->apartment_name,
            'dates' => $enquiry->checkin ? $enquiry->checkin->format('j M Y').' to '.$enquiry->checkout?->format('j M Y') : 'Not chosen',
            'guests' => $enquiry->guests ? $enquiry->guests.' '.str('guest')->plural($enquiry->guests) : 'Not given',
            'link' => route('admin.bookings.show', $enquiry),
        ]);
    }

    public function tradeDecision(TradeAccountDecided $event): void
    {
        $account = $event->account;
        if (! in_array($account->status, ['approved', 'rejected'], true)) {
            return;
        }

        $this->mailer->send($account->status === 'approved' ? 'customer_trade_approved' : 'customer_trade_rejected', $account->email, [
            'reference' => $account->lead?->reference ?? '',
            'name' => $account->contact_name,
            'business' => $account->business_name,
            'note' => $account->decision_note,
            'quote_link' => route('spirits.quote'),
        ]);
    }

    /**
     * The division inbox first, then each team member's own address.
     *
     * @param  array<string, scalar|null>  $values
     */
    private function toTeam(string $template, string $division, string $required, array $values): void
    {
        $inbox = self::teamInbox($division);
        $this->mailer->send($template, $inbox, $values);

        foreach (EnquiryRecipients::emails($division, $required, $inbox) as $email) {
            $this->mailer->send($template, $email, $values);
        }
    }

    /** The division's own inbox, then the shared team inbox, then the main company email. */
    public static function teamInbox(string $division): ?string
    {
        return config("jpos.mail.notify_{$division}") ?: config('jpos.mail.team_inbox') ?: config('jpos.contact.email');
    }

    /** @return array<string, string|null> */
    private function values(Lead $lead): array
    {
        return [
            'reference' => $lead->reference,
            'name' => $lead->name,
            'email' => $lead->email,
            'phone' => $lead->phone,
            'business' => $lead->company,
            'subject' => $lead->subject,
            'message' => $lead->message,
            'link' => route('admin.leads.show', $lead),
        ];
    }

    /** @return array<class-string, string> */
    public function subscribe(Dispatcher $events): array
    {
        return [
            LeadReceived::class => 'lead',
            BookingEnquiryReceived::class => 'booking',
            TradeAccountDecided::class => 'tradeDecision',
        ];
    }
}
