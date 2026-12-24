@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout title="Audit log" section="settings" heading="Settings" subheading="Every sign in and every change made in the dashboard, with who made it. Entries can never be edited or removed.">
    <x-slot:subnav><x-admin.settings-nav /></x-slot:subnav>

    <form method="GET" class="card mb-4 grid gap-3 p-4 sm:grid-cols-2 sm:p-4 lg:grid-cols-6">
        <label class="text-sm lg:col-span-2">Search<input name="q" value="{{ $filters['q'] ?? '' }}" class="input mt-1" placeholder="Name or description"></label>
        <label class="text-sm">Module
            <select name="module" class="input mt-1"><option value="">All</option>@foreach ($modules as $m)<option value="{{ $m }}" @selected(($filters['module'] ?? '') === $m)>{{ ucfirst(str_replace('_', ' ', $m)) }}</option>@endforeach</select>
        </label>
        <label class="text-sm">Action
            <select name="action" class="input mt-1"><option value="">All</option>@foreach ($actions as $a)<option value="{{ $a }}" @selected(($filters['action'] ?? '') === $a)>{{ ucfirst(str_replace('_', ' ', $a)) }}</option>@endforeach</select>
        </label>
        <label class="text-sm">From<input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="input mt-1"></label>
        <label class="text-sm">To<input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="input mt-1"></label>
        <div class="flex flex-wrap gap-2 lg:col-span-6">
            <button type="submit" class="btn-primary">Filter</button>
            <a href="{{ route('admin.audit.index') }}" class="btn-ghost">Clear</a>
            <a href="{{ route('admin.audit.export', request()->query()) }}" class="btn-light ml-auto"><x-ui.icon name="download" :size="16" /> Export CSV</a>
        </div>
    </form>

    @if ($logs->isEmpty())
        <x-admin.empty title="No entries">Nothing matches these filters.</x-admin.empty>
    @else
        <div class="card overflow-x-auto p-3 sm:p-3">
            <table class="data-table min-w-[48rem]">
                <thead><tr><th scope="col">When</th><th scope="col">Who</th><th scope="col">What</th><th scope="col">Module</th><th></th></tr></thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td class="whitespace-nowrap text-ink/70">{{ $log->created_at->timezone($tz)->format('j M Y, H:i') }}</td>
                            <td>{{ $log->user_name ?? 'System' }}</td>
                            <td class="max-w-md">{{ $log->description }}</td>
                            <td><span class="chip bg-mist text-ink/75">{{ ucfirst(str_replace('_', ' ', $log->module)) }}</span></td>
                            <td class="text-right"><a href="{{ route('admin.audit.show', $log) }}" class="btn-ghost px-2 text-xs">Details</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-admin.pagination :paginator="$logs" />
    @endif
</x-admin.layout>
