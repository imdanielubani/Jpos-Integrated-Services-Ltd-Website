@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout title="Booking enquiries" section="apartments" heading="WhatsApp booking enquiries" subheading="Every tap on Book on WhatsApp. These are enquiries, not bookings: update the status once the stay is agreed with the guest.">
    <x-slot:subnav><x-admin.apartments-nav /></x-slot:subnav>
    <x-slot:bannerActions>
        @foreach (\App\Models\BookingEnquiry::STATUSES as $key => $label)
            @if (($counts[$key] ?? 0) > 0)
                <a href="{{ route('admin.bookings.index', ['status' => $key]) }}" class="chip bg-cream/14 text-cream backdrop-blur-md hover:bg-cream/24"><span class="font-semibold">{{ $counts[$key] }}</span> {{ $label }}</a>
            @endif
        @endforeach
    </x-slot:bannerActions>

    <form method="GET" class="card mb-4 flex flex-wrap items-center gap-2">
        <label for="status" class="sr-only">Status</label>
        <select id="status" name="status" class="input w-auto">
            <option value="">Any status</option>
            @foreach (\App\Models\BookingEnquiry::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <label for="apartment" class="sr-only">Apartment</label>
        <select id="apartment" name="apartment" class="input w-auto">
            <option value="">Every apartment</option>
            @foreach ($apartments as $id => $name)
                <option value="{{ $id }}" @selected((string) ($filters['apartment'] ?? '') === (string) $id)>{{ $name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        @can('leads.export')
            <a href="{{ route('admin.bookings.export', $filters) }}" class="btn-light ml-auto"><x-ui.icon name="download" :size="16" /> Export CSV</a>
        @endcan
    </form>

    @if ($enquiries->isEmpty())
        <x-admin.empty title="No booking enquiries">They appear here when a guest taps Book on WhatsApp on an apartment page.</x-admin.empty>
    @else
        <div class="card hidden overflow-x-auto p-3 md:block sm:p-3">
            <table class="data-table">
                <thead><tr><th scope="col">Reference</th><th scope="col">Apartment</th><th scope="col">Stay</th><th scope="col">Guests</th><th scope="col">Status</th><th scope="col">Opened WhatsApp</th></tr></thead>
                <tbody>
                    @foreach ($enquiries as $enquiry)
                        <tr>
                            <td><a href="{{ route('admin.bookings.show', $enquiry) }}" class="font-mono text-xs font-semibold hover:underline">{{ $enquiry->reference }}</a></td>
                            <td>{{ $enquiry->apartment_name }}@if ($enquiry->customer_name)<span class="block text-xs text-ink/60">{{ $enquiry->customer_name }}</span>@endif</td>
                            <td class="whitespace-nowrap">{{ $enquiry->checkin ? $enquiry->checkin->format('j M').' to '.$enquiry->checkout->format('j M Y').' · '.$enquiry->nights.' '.\Illuminate\Support\Str::plural('night', $enquiry->nights) : 'Dates not chosen' }}</td>
                            <td>{{ $enquiry->guests ?? '' }}</td>
                            <td><x-admin.status :status="$enquiry->status" :label="\App\Models\BookingEnquiry::STATUSES[$enquiry->status]" /></td>
                            <td class="whitespace-nowrap text-ink/70">{{ $enquiry->created_at->timezone($tz)->format('j M, H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <ul class="space-y-3 md:hidden">
            @foreach ($enquiries as $enquiry)
                <li><a href="{{ route('admin.bookings.show', $enquiry) }}" class="card block">
                    <div class="flex items-center justify-between gap-3"><span class="font-mono text-xs font-semibold">{{ $enquiry->reference }}</span><x-admin.status :status="$enquiry->status" :label="\App\Models\BookingEnquiry::STATUSES[$enquiry->status]" /></div>
                    <p class="mt-2 font-medium">{{ $enquiry->apartment_name }}</p>
                    <p class="text-sm text-ink/70">{{ $enquiry->checkin ? $enquiry->checkin->format('j M').' to '.$enquiry->checkout->format('j M Y') : 'Dates not chosen' }}</p>
                    <p class="mt-2 text-xs text-ink/60">{{ $enquiry->created_at->timezone($tz)->format('j M Y, H:i') }}</p>
                </a></li>
            @endforeach
        </ul>
        <x-admin.pagination :paginator="$enquiries" />
    @endif
</x-admin.layout>
