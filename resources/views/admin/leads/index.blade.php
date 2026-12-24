@php
    $tz = config('jpos.admin.timezone');
    $active = collect($filters)->filter(fn ($v) => filled($v))->isNotEmpty();
@endphp

<x-admin.layout title="Leads" section="leads" heading="Lead inbox" subheading="Every form from the website in one place. Update the status as you go so the team can see what is handled.">
    <x-slot:bannerActions>
        @foreach (\App\Models\Lead::STATUSES as $key => $label)
            @if (($counts[$key] ?? 0) > 0)
                <a href="{{ route('admin.leads.index', ['status' => $key]) }}" class="chip bg-cream/14 text-cream backdrop-blur-md hover:bg-cream/24"><span class="font-semibold">{{ $counts[$key] }}</span> {{ $label }}</a>
            @endif
        @endforeach
    </x-slot:bannerActions>

    <form method="GET" class="card mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(0,2fr)_repeat(4,minmax(0,1fr))_auto]">
        <div>
            <label for="q" class="sr-only">Search</label>
            <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Search name, email, phone or reference" class="input">
        </div>
        <div>
            <label for="division" class="sr-only">Division</label>
            <select id="division" name="division" class="input">
                <option value="">All divisions</option>
                @foreach ($divisions as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['division'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="category" class="sr-only">Type</label>
            <select id="category" name="category" class="input">
                <option value="">All types</option>
                @foreach (\App\Models\Lead::CATEGORIES as $key => [$label, $division])
                    @if (array_key_exists($division, $divisions))
                        <option value="{{ $key }}" @selected(($filters['category'] ?? '') === $key)>{{ $label }}</option>
                    @endif
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="sr-only">Status</label>
            <select id="status" name="status" class="input">
                <option value="">Any status</option>
                @foreach (\App\Models\Lead::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="assigned" class="sr-only">Assigned</label>
            <select id="assigned" name="assigned" class="input">
                <option value="">Anyone</option>
                <option value="me" @selected(($filters['assigned'] ?? '') === 'me')>Assigned to me</option>
                <option value="none" @selected(($filters['assigned'] ?? '') === 'none')>Not assigned</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary"><x-ui.icon name="filter" :size="16" /> Filter</button>
            @if ($active)
                <a href="{{ route('admin.leads.index') }}" class="btn-ghost">Clear</a>
            @endif
        </div>
        <div class="flex flex-wrap items-center gap-2 text-sm text-ink/70 sm:col-span-2 lg:col-span-full">
            <label for="from">Received from</label>
            <input id="from" name="from" type="date" value="{{ $filters['from'] ?? '' }}" class="input w-auto">
            <label for="to">to</label>
            <input id="to" name="to" type="date" value="{{ $filters['to'] ?? '' }}" class="input w-auto">
            @can('leads.export')
                <a href="{{ route('admin.leads.export', $filters) }}" class="btn-light ml-auto"><x-ui.icon name="download" :size="16" /> Export CSV</a>
            @endcan
        </div>
    </form>

    @if ($leads->isEmpty())
        <x-admin.empty :title="$active ? 'No enquiries match these filters' : 'No enquiries yet'">
            {{ $active ? 'Try clearing a filter.' : 'Enquiries appear here as soon as a visitor sends a form on the website.' }}
        </x-admin.empty>
    @else
        {{-- Table on larger screens --}}
        <div class="card hidden overflow-x-auto p-3 md:block sm:p-3">
            <table class="data-table">
                <thead>
                    <tr><th scope="col">Reference</th><th scope="col">From</th><th scope="col">Type</th><th scope="col">Subject</th><th scope="col">Status</th><th scope="col">Assigned</th><th scope="col">Received</th></tr>
                </thead>
                <tbody>
                    @foreach ($leads as $lead)
                        <tr>
                            <td><a href="{{ route('admin.leads.show', $lead) }}" class="font-mono text-xs font-semibold hover:underline">{{ $lead->reference }}</a></td>
                            <td>{{ $lead->name }}@if ($lead->company)<span class="block text-xs text-ink/60">{{ $lead->company }}</span>@endif</td>
                            <td class="whitespace-nowrap">{{ $lead->categoryLabel() }}</td>
                            <td class="max-w-64 truncate text-ink/75">{{ $lead->subject }}</td>
                            <td><x-admin.status :status="$lead->status" :label="\App\Models\Lead::STATUSES[$lead->status]" /></td>
                            <td class="text-ink/75">{{ $lead->assignee?->name ?? 'Nobody' }}</td>
                            <td class="whitespace-nowrap text-ink/70">{{ $lead->created_at->timezone($tz)->format('j M, H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Cards on phones --}}
        <ul class="space-y-3 md:hidden">
            @foreach ($leads as $lead)
                <li>
                    <a href="{{ route('admin.leads.show', $lead) }}" class="card block">
                        <div class="flex items-center justify-between gap-3">
                            <span class="font-mono text-xs font-semibold">{{ $lead->reference }}</span>
                            <x-admin.status :status="$lead->status" :label="\App\Models\Lead::STATUSES[$lead->status]" />
                        </div>
                        <p class="mt-2 font-medium">{{ $lead->name }}</p>
                        <p class="text-sm text-ink/70">{{ $lead->categoryLabel() }}@if ($lead->company) · {{ $lead->company }}@endif</p>
                        <p class="mt-2 text-xs text-ink/60">{{ $lead->created_at->timezone($tz)->format('j M Y, H:i') }}</p>
                    </a>
                </li>
            @endforeach
        </ul>

        <x-admin.pagination :paginator="$leads" />
    @endif
</x-admin.layout>
