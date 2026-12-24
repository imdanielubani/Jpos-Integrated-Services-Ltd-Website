@php
    $nights = $quote?->nights ?? $checkin->diffInDays($checkout);
    $message = "Hello Jpos Integrated, I would like to book the {$apartment->name} from {$checkin->format('j M Y')} to {$checkout->format('j M Y')} ({$nights} nights) for {$details['guests']} guests.";
@endphp

<x-layouts.app :seo="$seo" :page="'Booking status: '.$apartment->name" :motion="false">
    <div class="bg-cream pb-24">
        @include('pages.apartments.book._layout-top', [
            'step' => 4, 'heading' => 'Booking request status',
            'back' => route('apartments.show', $apartment->slug), 'backLabel' => 'Back to the apartment',
        ])

        <div class="container-site mt-10 grid gap-12 lg:grid-cols-12 lg:gap-10">
            <div class="lg:col-span-7">
                <x-forms.preview-outcome title="Booking request" :page="$apartment->name" :whatsapp="$message" :summary="[
                    'Apartment' => $apartment->name,
                    'Dates' => $checkin->format('j M').' to '.$checkout->format('j M Y'),
                    'Guests' => $details['guests'],
                    'Name' => $details['name'],
                ]" />
            </div>
            <aside class="lg:col-span-4 lg:col-start-9" aria-label="Your stay">
                @include('pages.apartments.book._summary', ['guests' => $details['guests']])
            </aside>
        </div>
    </div>
</x-layouts.app>
