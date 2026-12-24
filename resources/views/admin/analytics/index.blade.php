@php
    $hours = fn (?float $h): string => $h === null ? 'No data' : ($h < 1 ? round($h * 60).' min' : ($h < 48 ? $h.' h' : round($h / 24, 1).' days'));
@endphp

<x-admin.layout title="Analytics" section="overview" heading="Analytics" subheading="How enquiries arrive and how quickly the team answers. Figures come only from enquiries received through the website.">
    <x-slot:subnav>
        <li><a href="{{ route('admin.dashboard') }}" class="subtab-link">Overview</a></li>
        <li><a href="{{ route('admin.analytics') }}" class="subtab-link" aria-current="page">Analytics</a></li>
    </x-slot:subnav>

    <div class="mb-4 flex justify-end"><x-admin.period-filter :period="$period" /></div>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Enquiries', $summary['total'], 'In the selected period'],
            ['Converted', $summary['rate'] === null ? 'No data' : $summary['rate'].'%', $summary['converted'].' marked converted'],
            ['Median first reply', $hours($summary['median_hours']), $summary['answered'].' answered so far'],
            ['Answered within a day', $summary['same_day'] === null ? 'No data' : $summary['same_day'].'%', 'Of those answered'],
        ] as [$label, $value, $note])
            <div class="card p-5 sm:p-5">
                <p class="text-sm text-ink/65">{{ $label }}</p>
                <p class="mt-2 font-display text-3xl tabular-nums">{{ $value }}</p>
                <p class="mt-1 text-xs text-ink/60">{{ $note }}</p>
            </div>
        @endforeach
    </section>

    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        <section class="card">
            <h3 class="text-lg">Where enquiries stand</h3>
            <x-admin.bar-list :rows="$statuses" />
        </section>
        <section class="card">
            <h3 class="text-lg">Type of enquiry</h3>
            <x-admin.bar-list :rows="$categories" />
        </section>
        <section class="card">
            <h3 class="text-lg">Median time to first reply</h3>
            <x-admin.bar-list :rows="array_map(fn ($r) => ['label' => $r['label'], 'value' => $r['value'], 'note' => '('.$r['answered'].')'], $response)" unit="h" empty="No enquiry has been marked as contacted yet." />
            <p class="mt-4 text-xs text-ink/60">Measured from arrival to the first time someone moved it out of New. The number in brackets is how many were answered.</p>
        </section>
        <section class="card">
            <h3 class="text-lg">Pages enquiries came from</h3>
            <x-admin.bar-list :rows="$pages" />
        </section>
        @can('apartments.bookings')
            <section class="card lg:col-span-2">
                <h3 class="text-lg">WhatsApp booking taps by apartment</h3>
                <x-admin.bar-list :rows="array_map(fn ($r) => ['label' => $r['label'], 'value' => $r['value'], 'note' => '('.$r['confirmed'].' confirmed)'], $apartments)" />
                <p class="mt-4 text-xs text-ink/60">A tap means a guest opened WhatsApp with the booking message. Confirmed is set by the team once the stay is agreed.</p>
            </section>
        @endcan
    </div>
</x-admin.layout>
