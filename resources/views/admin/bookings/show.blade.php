@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout :title="$enquiry->reference" section="apartments" :heading="$enquiry->apartment_name" :subheading="'Booking enquiry '.$enquiry->reference">
    <x-slot:subnav><x-admin.apartments-nav /></x-slot:subnav>
    <a href="{{ route('admin.bookings.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> All booking enquiries</a>

    <div class="grid gap-4 lg:grid-cols-3">
        <section class="card lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="text-lg">What the guest asked for</h3>
                    <p class="text-sm text-ink/65">Opened WhatsApp {{ ($enquiry->whatsapp_opened_at ?? $enquiry->created_at)->timezone($tz)->format('l j F Y, H:i') }}</p>
                </div>
                <x-admin.status :status="$enquiry->status" :label="\App\Models\BookingEnquiry::STATUSES[$enquiry->status]" />
            </div>
            <dl class="mt-5 grid gap-4 sm:grid-cols-4">
                <div><dt class="text-xs text-ink/60">Check in</dt><dd class="font-medium">{{ $enquiry->checkin?->format('D j M Y') ?? 'Not chosen' }}</dd></div>
                <div><dt class="text-xs text-ink/60">Check out</dt><dd class="font-medium">{{ $enquiry->checkout?->format('D j M Y') ?? 'Not chosen' }}</dd></div>
                <div><dt class="text-xs text-ink/60">Nights</dt><dd class="font-medium">{{ $enquiry->nights ?? '' }}</dd></div>
                <div><dt class="text-xs text-ink/60">Guests</dt><dd class="font-medium">{{ $enquiry->guests ?? '' }}</dd></div>
            </dl>
            <p class="mt-5 rounded-xl bg-cream px-4 py-3 text-sm text-ink/75">The guest's phone number is not known until they message on WhatsApp. Find their message by the apartment name and dates, then add their details here.</p>
            @if ($enquiry->apartment && ! $enquiry->apartment->trashed())
                <a href="{{ route('admin.apartments.edit', $enquiry->apartment) }}" class="btn-light mt-5">Open the apartment <x-ui.icon name="arrow-right" :size="16" /></a>
            @endif

            @if ($history->isNotEmpty())
                <h3 class="mt-8 text-lg">History</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach ($history as $entry)
                        <li class="text-ink/75"><span class="text-ink">{{ $entry->user_name ?? 'System' }}</span>
                            @if (isset($entry->new_values['status']))changed the status to {{ \App\Models\BookingEnquiry::STATUSES[$entry->new_values['status']] ?? $entry->new_values['status'] }}@else updated the details @endif
                            <span class="block text-xs text-ink/55">{{ $entry->created_at->timezone($tz)->format('j M Y, H:i') }}</span></li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="card">
            <h3 class="text-lg">Outcome</h3>
            <form method="POST" action="{{ route('admin.bookings.update', $enquiry) }}" class="mt-4 space-y-4" x-data="{ status: @js(old('status', $enquiry->status)) }">
                @csrf @method('PUT')
                <x-admin.field name="status" label="Status" type="select" :options="\App\Models\BookingEnquiry::STATUSES" :value="$enquiry->status" x-model="status" />
                @if ($enquiry->checkin && $enquiry->apartment)
                    <div x-show="status === 'confirmed'" x-cloak>
                        <x-admin.toggle name="block_dates" label="Block these nights on the website" :checked="true" help="{{ $enquiry->checkin->format('j M') }} to {{ $enquiry->checkout->subDay()->format('j M Y') }}" />
                    </div>
                @endif
                <x-admin.field name="customer_name" label="Guest name" :value="$enquiry->customer_name" />
                <x-admin.field name="customer_phone" label="Guest phone" type="tel" :value="$enquiry->customer_phone" />
                <x-admin.field name="assigned_to" label="Handled by" type="select" :options="['' => 'Nobody'] + $team" :value="$enquiry->assigned_to" />
                <x-admin.field name="outcome_note" label="Notes" type="textarea" rows="3" :value="$enquiry->outcome_note" help="Agreed price, deposit received, special requests." />
                <button type="submit" class="btn-primary w-full">Save</button>
            </form>
        </section>
    </div>
</x-admin.layout>
