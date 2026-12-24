<x-admin.layout title="Overview" section="overview">
    @can('analytics.view')
        <x-slot:subnav>
            <li><a href="{{ route('admin.dashboard') }}" class="subtab-link" aria-current="page">Overview</a></li>
            <li><a href="{{ route('admin.analytics') }}" class="subtab-link">Analytics</a></li>
        </x-slot:subnav>
    @endcan
    <x-slot:bannerActions>
        @foreach ($catalogue as $label => $value)
            <span class="chip bg-cream/14 text-cream backdrop-blur-md"><span class="font-semibold">{{ $value }}</span> {{ $label }}</span>
        @endforeach
    </x-slot:bannerActions>

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-heading">Activity</h2>
            <p class="text-sm text-ink/65">{{ $period->label() }}, compared with the {{ $period->days() }} days before.</p>
        </div>
        <x-admin.period-filter :period="$period" />
    </div>

    @if ($cards)
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($cards as $card)
                <article class="card flex flex-col">
                    <p class="text-sm text-ink/70">{{ $card['label'] }}</p>
                    <div class="mt-3 flex items-baseline gap-2.5">
                        <p class="font-display text-[2.5rem] leading-none tabular-nums">{{ number_format($card['value']) }}</p>
                        @if ($card['previous'] !== null)
                            @php $change = $card['value'] - $card['previous']; @endphp
                            <span class="chip {{ $change >= 0 ? 'bg-success/12 text-success' : 'bg-danger/10 text-danger' }}">
                                <x-ui.icon :name="$change >= 0 ? 'arrow-up' : 'arrow-down'" :size="12" />
                                {{ $change >= 0 ? '+' : '' }}{{ $change }}
                                <span class="sr-only">compared with {{ $card['previous'] }} in the previous period</span>
                            </span>
                        @endif
                    </div>
                    <p class="mt-2 text-sm text-ink/65">{{ $card['note'] }}</p>
                    @if ($card['url'])
                        <a href="{{ $card['url'] }}" class="mt-auto inline-flex items-center gap-1.5 pt-4 text-sm font-medium text-brass-dark hover:underline">View <x-ui.icon name="arrow-right" :size="14" /></a>
                    @endif
                </article>
            @endforeach
        </div>
    @endif

    @if ($overTime || $divisions)
        <div class="mt-4 grid gap-4 lg:grid-cols-3">
            @if ($overTime)
                <section class="card lg:col-span-2">
                    <div class="flex items-baseline justify-between gap-3">
                        <h3 class="text-lg">Enquiries over time</h3>
                        <p class="text-sm text-ink/65">{{ array_sum(array_column($overTime, 'value')) }} in total</p>
                    </div>
                    <x-admin.bar-chart :series="$overTime" label="Enquiries" class="mt-4" />
                </section>
            @endif

            @if ($divisions)
                @php $largest = max(1, ...array_column($divisions, 'value')); @endphp
                <section class="card">
                    <h3 class="text-lg">By division</h3>
                    <ul class="mt-5 space-y-4">
                        @foreach ($divisions as $division)
                            <li>
                                <div class="flex justify-between text-sm"><span>{{ $division['label'] }}</span><span class="font-semibold tabular-nums">{{ $division['value'] }}</span></div>
                                <div class="mt-1.5 h-2 rounded-full bg-mist" aria-hidden="true">
                                    <div class="h-2 rounded-full bg-brass-dark" style="width: {{ round(100 * $division['value'] / $largest, 1) }}%"></div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-5 text-xs text-ink/60">Apartments includes WhatsApp booking taps.</p>
                </section>
            @endif
        </div>
    @endif

    @if ($recent->isNotEmpty() || auth()->user()->can('leads.view'))
        <section class="card mt-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-lg">Latest enquiries</h3>
                @if (Route::has('admin.leads.index'))
                    <a href="{{ route('admin.leads.index') }}" class="btn-light">Open the inbox</a>
                @endif
            </div>
            @if ($recent->isEmpty())
                <p class="mt-6 rounded-xl bg-cream px-4 py-8 text-center text-ink/65">No enquiries yet. They appear here as soon as a visitor sends a form.</p>
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="data-table min-w-[40rem]">
                        <thead>
                            <tr><th scope="col">Reference</th><th scope="col">From</th><th scope="col">Type</th><th scope="col">Status</th><th scope="col">Received</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($recent as $lead)
                                <tr>
                                    <td class="font-mono text-xs font-semibold">
                                        @if (Route::has('admin.leads.show'))
                                            <a href="{{ route('admin.leads.show', $lead) }}" class="hover:underline">{{ $lead->reference }}</a>
                                        @else
                                            {{ $lead->reference }}
                                        @endif
                                    </td>
                                    <td>{{ $lead->name }}@if ($lead->company)<span class="block text-xs text-ink/60">{{ $lead->company }}</span>@endif</td>
                                    <td>{{ $lead->categoryLabel() }}</td>
                                    <td><x-admin.status :status="$lead->status" :label="\App\Models\Lead::STATUSES[$lead->status] ?? null" /></td>
                                    <td class="whitespace-nowrap text-ink/70">{{ $lead->created_at->timezone(config('jpos.admin.timezone', 'Africa/Lagos'))->format('j M, H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif
</x-admin.layout>
