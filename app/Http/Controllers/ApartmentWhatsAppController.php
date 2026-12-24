<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Events\BookingEnquiryReceived;
use App\Models\Apartment;
use App\Models\BookingEnquiry;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Records a tap on Book on WhatsApp as a booking enquiry. It is interest
 * only: the stay is agreed on WhatsApp and the team updates the status by
 * hand. Nothing here ever marks a booking as confirmed.
 */
final class ApartmentWhatsAppController extends Controller
{
    /** Repeat taps for the same stay within this window update one enquiry. */
    private const REPEAT_WINDOW_MINUTES = 30;

    public function __invoke(Request $request, string $slug): Response
    {
        $apartment = Apartment::published()->where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'checkin' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
            'checkout' => ['nullable', 'required_with:checkin', 'date_format:Y-m-d', 'after:checkin'],
            'guests' => ['nullable', 'integer', 'min:1', 'max:'.($apartment->max_guests ?? config('jpos.apartments.max_guests'))],
        ]);

        $checkin = isset($data['checkin']) ? CarbonImmutable::parse($data['checkin']) : null;
        $checkout = isset($data['checkout']) ? CarbonImmutable::parse($data['checkout']) : null;
        $attributes = [
            'apartment_id' => $apartment->id,
            'apartment_name' => $apartment->name,
            'checkin' => $checkin,
            'checkout' => $checkout,
            'nights' => $checkin && $checkout ? (int) $checkin->diffInDays($checkout) : null,
            'guests' => $data['guests'] ?? null,
            'source_page' => route('apartments.show', $apartment->slug),
            'whatsapp_opened_at' => now(),
        ];

        $key = "booking_enquiry.{$apartment->id}";
        $recent = BookingEnquiry::where('id', $request->session()->get($key))
            ->where('status', 'new')
            ->where('created_at', '>=', now()->subMinutes(self::REPEAT_WINDOW_MINUTES))
            ->first();

        if ($recent) {
            $recent->update($attributes);
        } else {
            $enquiry = BookingEnquiry::create([...$attributes, 'status' => 'new']);
            $request->session()->put($key, $enquiry->id);
            BookingEnquiryReceived::dispatch($enquiry);
        }

        return response()->noContent();
    }
}
