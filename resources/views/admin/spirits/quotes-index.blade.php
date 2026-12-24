@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout title="Quote requests" section="spirits" heading="Quote requests" subheading="Trade buyers asking for prices. Quotes are prepared and sent by the team, never shown on the website.">
    <x-slot:subnav><x-admin.spirits-nav /></x-slot:subnav>

    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.quotes.index') }}" class="subtab-link bg-white" @if (! $status) aria-current="page" @endif>All</a>
        @foreach (\App\Models\QuoteRequest::STATUSES as $key => $label)
            <a href="{{ route('admin.quotes.index', ['status' => $key]) }}" class="subtab-link bg-white" @if ($status === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </div>

    @if ($quotes->isEmpty())
        <x-admin.empty title="No quote requests">Requests from the Request a trade quote form appear here.</x-admin.empty>
    @else
        <div class="card overflow-x-auto p-3 sm:p-3">
            <table class="data-table min-w-[44rem]">
                <thead><tr><th scope="col">Reference</th><th scope="col">Business</th><th scope="col">Brands</th><th scope="col">Status</th><th scope="col">Received</th></tr></thead>
                <tbody>
                    @foreach ($quotes as $quote)
                        <tr>
                            <td><a href="{{ route('admin.quotes.show', $quote) }}" class="font-mono text-xs font-semibold hover:underline">{{ $quote->reference }}</a></td>
                            <td><span class="font-medium">{{ $quote->business_name }}</span><span class="block text-xs text-ink/60">{{ $quote->delivery_location }}</span></td>
                            <td class="max-w-72 text-ink/75">{{ $quote->items->pluck('brand_name')->implode(', ') }}</td>
                            <td><x-admin.status :status="$quote->status" :label="\App\Models\QuoteRequest::STATUSES[$quote->status]" /></td>
                            <td class="whitespace-nowrap text-ink/70">{{ $quote->created_at->timezone($tz)->format('j M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-admin.pagination :paginator="$quotes" />
    @endif
</x-admin.layout>
