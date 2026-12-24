@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout :title="$quote->reference" section="spirits" :heading="$quote->business_name" :subheading="'Quote request '.$quote->reference">
    <x-slot:subnav><x-admin.spirits-nav /></x-slot:subnav>
    <a href="{{ route('admin.quotes.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> Quote requests</a>

    <form method="POST" action="{{ route('admin.quotes.update', $quote) }}" class="grid gap-4 lg:grid-cols-3">
        @csrf @method('PUT')
        <section class="card lg:col-span-2">
            <h3 class="text-lg">Requested brands</h3>
            <ul class="mt-4 divide-y divide-mist">
                @foreach ($quote->items as $item)
                    <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                        <span class="font-medium">{{ $item->brand_name }}</span>
                        <label class="flex items-center gap-2 text-sm text-ink/70">Cases agreed
                            <input type="number" name="cases[{{ $item->id }}]" value="{{ old("cases.{$item->id}", $item->cases) }}" min="0" class="input w-28">
                        </label>
                    </li>
                @endforeach
            </ul>
            <dl class="mt-5 grid gap-4 border-t border-mist pt-5 sm:grid-cols-2">
                <div><dt class="text-xs text-ink/60">Contact</dt><dd>{{ $quote->contact_name }}</dd></div>
                <div><dt class="text-xs text-ink/60">Business type</dt><dd>{{ \App\Http\Requests\Spirits\TradeFormRequest::BUSINESS_TYPES[$quote->business_type] ?? $quote->business_type }}</dd></div>
                <div><dt class="text-xs text-ink/60">Email</dt><dd><a href="mailto:{{ $quote->email }}?subject={{ rawurlencode('Your quote '.$quote->reference) }}" class="break-all underline">{{ $quote->email }}</a></dd></div>
                <div><dt class="text-xs text-ink/60">Phone</dt><dd><a href="tel:{{ preg_replace('/[^\d+]/', '', $quote->phone) }}" class="underline">{{ $quote->phone }}</a></dd></div>
                <div><dt class="text-xs text-ink/60">Delivery to</dt><dd>{{ $quote->delivery_location }}</dd></div>
                <div><dt class="text-xs text-ink/60">Received</dt><dd>{{ $quote->created_at->timezone($tz)->format('j F Y, H:i') }}</dd></div>
            </dl>
            @if ($quote->notes)<p class="mt-5 rounded-xl bg-cream px-4 py-3 whitespace-pre-line">{{ $quote->notes }}</p>@endif
        </section>
        <section class="card space-y-4">
            <h3 class="text-lg">Progress</h3>
            <x-admin.field name="status" label="Status" type="select" :options="\App\Models\QuoteRequest::STATUSES" :value="$quote->status" />
            <x-admin.field name="handled_by" label="Handled by" type="select" :options="['' => 'Nobody'] + $team" :value="$quote->handled_by" />
            <button type="submit" class="btn-primary w-full">Save</button>
            @if ($quote->lead)
                <a href="{{ route('admin.leads.show', $quote->lead) }}" class="btn-light w-full">Notes in the lead inbox</a>
            @endif
        </section>
    </form>
</x-admin.layout>
