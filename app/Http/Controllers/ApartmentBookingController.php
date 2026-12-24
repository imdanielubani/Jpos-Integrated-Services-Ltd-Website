<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Booking\StayQuote;
use App\Content\ApartmentRepository;
use App\Content\ApartmentSearch;
use App\Http\Requests\BookingDetailsRequest;
use App\Support\Seo;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Fluent;

/**
 * Booking request flow: guest details, review, then status.
 *
 * Guest details travel in the request body and the session, never in the
 * URL. Until the booking backend is live the final step states plainly
 * that nothing was sent and offers WhatsApp or a phone call instead.
 */
final class ApartmentBookingController extends Controller
{
    public const STEPS = ['Your stay', 'Your details', 'Review', 'Request'];

    public function __construct(private readonly ApartmentRepository $apartments) {}

    public function create(Request $request, string $slug): View|RedirectResponse
    {
        $apartment = $this->apartments->findOrFail($slug);
        $search = ApartmentSearch::fromQuery($request->query());

        if ($search->nights() === null) {
            return $this->backToApartment($apartment, $search, 'Choose your arrival and departure dates to continue.');
        }

        if ($problem = $this->stayProblem($apartment, $search->checkin, $search->checkout, $search->guests ?? 1)) {
            return $this->backToApartment($apartment, $search, $problem);
        }

        return view('pages.apartments.book.create', [
            'seo' => $this->seo("Book {$apartment->name}"),
            'apartment' => $apartment,
            'search' => $search,
            'guests' => $search->guests ?? 2,
            'quote' => StayQuote::for($apartment, $search->checkin, $search->checkout),
            'details' => session($this->sessionKey($slug), []),
        ]);
    }

    public function store(BookingDetailsRequest $request, string $slug): RedirectResponse
    {
        $apartment = $this->apartments->findOrFail($slug);
        $details = $request->details();
        $checkin = CarbonImmutable::createFromFormat('Y-m-d', $details['checkin'])->startOfDay();
        $checkout = CarbonImmutable::createFromFormat('Y-m-d', $details['checkout'])->startOfDay();

        if ($problem = $this->stayProblem($apartment, $checkin, $checkout, (int) $details['guests'])) {
            return back()->withInput()->withErrors(['checkout' => $problem]);
        }

        $request->session()->put($this->sessionKey($slug), $details);

        if ($request->input('step') !== 'confirm') {
            return to_route('apartments.book.review', $slug);
        }

        $request->session()->flash($this->statusKey($slug), true);

        return to_route('apartments.book.status', $slug);
    }

    public function review(string $slug): View|RedirectResponse
    {
        $apartment = $this->apartments->findOrFail($slug);
        $details = session($this->sessionKey($slug));

        if (! $details) {
            return to_route('apartments.show', $slug);
        }

        $checkin = CarbonImmutable::parse($details['checkin']);
        $checkout = CarbonImmutable::parse($details['checkout']);

        return view('pages.apartments.book.review', [
            'seo' => $this->seo("Review your stay at {$apartment->name}"),
            'apartment' => $apartment,
            'details' => $details,
            'checkin' => $checkin,
            'checkout' => $checkout,
            'quote' => StayQuote::for($apartment, $checkin, $checkout),
        ]);
    }

    public function status(string $slug): View|RedirectResponse
    {
        $apartment = $this->apartments->findOrFail($slug);
        $details = session($this->sessionKey($slug));

        if (! $details || ! session($this->statusKey($slug))) {
            return to_route('apartments.show', $slug);
        }

        $checkin = CarbonImmutable::parse($details['checkin']);
        $checkout = CarbonImmutable::parse($details['checkout']);

        return view('pages.apartments.book.status', [
            'seo' => $this->seo('Booking request status'),
            'apartment' => $apartment,
            'details' => $details,
            'checkin' => $checkin,
            'checkout' => $checkout,
            'quote' => StayQuote::for($apartment, $checkin, $checkout),
        ]);
    }

    private function stayProblem(Fluent $apartment, CarbonImmutable $checkin, CarbonImmutable $checkout, int $guests): ?string
    {
        if ($apartment->max_guests !== null && $guests > $apartment->max_guests) {
            return "This home sleeps up to {$apartment->max_guests} guests.";
        }

        if (! $this->apartments->isAvailable($apartment, $checkin, $checkout)) {
            return 'Some of these nights are already booked. Please choose other dates.';
        }

        return null;
    }

    private function backToApartment(Fluent $apartment, ApartmentSearch $search, string $notice): RedirectResponse
    {
        return redirect()
            ->to(route('apartments.show', ['slug' => $apartment->slug, ...$search->toQuery()]).'#stay-panel-title')
            ->with('notice', $notice);
    }

    private function seo(string $title): Seo
    {
        return new Seo(title: $title, description: 'Request a stay in a Jpos serviced apartment.', index: false);
    }

    private function sessionKey(string $slug): string
    {
        return "booking.{$slug}";
    }

    private function statusKey(string $slug): string
    {
        return "booking_status.{$slug}";
    }
}
