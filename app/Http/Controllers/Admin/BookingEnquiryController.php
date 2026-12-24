<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Http\Controllers\Controller;
use App\Models\Apartment;
use App\Models\AuditLog;
use App\Models\BookingEnquiry;
use App\Models\User;
use App\Support\CsvExport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * WhatsApp booking taps. The team agrees each stay on WhatsApp and records
 * the outcome here; only a person can mark a booking as confirmed.
 */
final class BookingEnquiryController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.bookings.index', [
            'enquiries' => $this->filtered($request)->with('assignee:id,name')->latest()->paginate(25)->withQueryString(),
            'filters' => $request->only(['status', 'apartment']),
            'apartments' => Apartment::withTrashed()->orderBy('name')->pluck('name', 'id'),
            'counts' => BookingEnquiry::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(BookingEnquiry $booking): View
    {
        return view('admin.bookings.show', [
            'enquiry' => $booking->load('apartment', 'assignee'),
            'team' => User::where('is_active', true)->orderBy('name')->pluck('name', 'id')->all(),
            'history' => AuditLog::where('auditable_type', $booking->getMorphClass())->where('auditable_id', $booking->id)->latest('created_at')->limit(20)->get(),
        ]);
    }

    public function update(Request $request, BookingEnquiry $booking): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(BookingEnquiry::STATUSES))],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'regex:/^[0-9+()\s]{7,30}$/'],
            'assigned_to' => ['nullable', 'integer', Rule::exists(User::class, 'id')->where('is_active', true)],
            'outcome_note' => ['nullable', 'string', 'max:2000'],
            'block_dates' => ['boolean'],
        ]);

        DB::transaction(function () use ($booking, $data): void {
            $booking->fill(collect($data)->except('block_dates')->all());
            Audit::save('bookings', $booking, "Updated booking enquiry {$booking->reference}");

            $canBlock = $data['status'] === 'confirmed' && ($data['block_dates'] ?? false)
                && $booking->apartment && $booking->checkin && $booking->checkout;
            if ($canBlock) {
                $range = $booking->apartment->blockedDates()->firstOrCreate(
                    ['starts_on' => $booking->checkin->format('Y-m-d'), 'ends_on' => $booking->checkout->subDay()->format('Y-m-d')],
                    ['note' => $booking->reference],
                );
                if ($range->wasRecentlyCreated) {
                    Audit::record('dates_blocked', 'apartments', $booking->apartment, "Blocked the dates of {$booking->reference}");
                }
            }
        });

        return back()->with('success', "{$booking->reference} updated.");
    }

    public function export(Request $request): StreamedResponse
    {
        abort_unless($request->user()->can('leads.export'), 403);
        Audit::record('exported', 'bookings', null, 'Exported booking enquiries', context: $request->only(['status', 'apartment']));
        $tz = config('jpos.admin.timezone');

        return CsvExport::download('jpos-booking-enquiries-'.now($tz)->format('Y-m-d').'.csv',
            ['Reference', 'Opened WhatsApp', 'Apartment', 'Check in', 'Check out', 'Nights', 'Guests', 'Status', 'Guest name', 'Guest phone', 'Outcome'],
            $this->filtered($request)->latest()->lazy(500)->map(fn (BookingEnquiry $e): array => [
                $e->reference, $e->created_at->timezone($tz)->format('Y-m-d H:i'), $e->apartment_name, $e->checkin?->format('Y-m-d'),
                $e->checkout?->format('Y-m-d'), $e->nights, $e->guests, BookingEnquiry::STATUSES[$e->status] ?? $e->status,
                $e->customer_name, $e->customer_phone, $e->outcome_note,
            ]));
    }

    private function filtered(Request $request)
    {
        return BookingEnquiry::query()
            ->when(array_key_exists((string) $request->query('status'), BookingEnquiry::STATUSES), fn ($q) => $q->where('status', $request->query('status')))
            ->when(ctype_digit((string) $request->query('apartment')), fn ($q) => $q->where('apartment_id', (int) $request->query('apartment')));
    }
}
