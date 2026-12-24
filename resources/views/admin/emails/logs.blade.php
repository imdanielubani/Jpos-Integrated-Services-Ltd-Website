@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout title="Delivery log" section="emails" heading="Emails" subheading="Every email the website has tried to send. Message contents are not kept, only who it went to and what happened.">
    <x-slot:subnav><x-admin.emails-nav /></x-slot:subnav>

    <section class="mb-4 grid gap-3 sm:grid-cols-3">
        <div class="card p-4 sm:p-4"><p class="text-xs text-ink/60">Queue</p><p class="mt-1 font-medium">{{ $queue['driver'] === 'sync' ? 'Sent straight away' : ucfirst($queue['driver']) }}</p></div>
        <div class="card p-4 sm:p-4"><p class="text-xs text-ink/60">Waiting to send</p><p class="mt-1 font-medium">{{ $queue['waiting'] ?? 'Not tracked' }}@if ($queue['oldest']) <span class="text-xs text-ink/60">oldest {{ \Carbon\CarbonImmutable::createFromTimestamp($queue['oldest'])->diffForHumans() }}</span>@endif</p></div>
        <div class="card flex items-center justify-between gap-3 p-4 sm:p-4">
            <div><p class="text-xs text-ink/60">Failed jobs</p><p class="mt-1 font-medium {{ $queue['failed'] ? 'text-danger' : '' }}">{{ $queue['failed'] }}</p></div>
            @if ($queue['failed'])
                @can('emails.manage')
                    <form method="POST" action="{{ route('admin.emails.retry') }}">@csrf<button type="submit" class="btn-light">Retry all</button></form>
                @endcan
            @endif
        </div>
    </section>

    <form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-4 sm:p-4">
        <label class="text-sm">Recipient<input name="q" value="{{ $filters['q'] ?? '' }}" class="input mt-1 w-56"></label>
        <label class="text-sm">Status
            <select name="status" class="input mt-1 w-auto"><option value="">All</option>@foreach (\App\Models\EmailLog::STATUSES as $k => $l)<option value="{{ $k }}" @selected(($filters['status'] ?? '') === $k)>{{ $l }}</option>@endforeach</select>
        </label>
        <label class="text-sm">Email
            <select name="template" class="input mt-1 w-auto"><option value="">All</option>@foreach ($templates as $k => $l)<option value="{{ $k }}" @selected(($filters['template'] ?? '') === $k)>{{ $l }}</option>@endforeach</select>
        </label>
        <button type="submit" class="btn-primary">Filter</button>
    </form>

    @if ($logs->isEmpty())
        <x-admin.empty title="No emails yet">Emails appear here as soon as the website sends one.</x-admin.empty>
    @else
        <div class="card overflow-x-auto p-3 sm:p-3">
            <table class="data-table min-w-[48rem]">
                <thead><tr><th scope="col">When</th><th scope="col">To</th><th scope="col">Subject</th><th scope="col">Status</th></tr></thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td class="whitespace-nowrap text-ink/70">{{ $log->created_at->timezone($tz)->format('j M, H:i') }}</td>
                            <td class="break-all">{{ $log->recipient }}</td>
                            <td class="max-w-sm">{{ $log->subject }}@if ($log->is_test) <span class="chip ml-1 bg-mist text-ink/70">Test</span>@endif
                                @if ($log->error)<span class="block text-xs text-danger">{{ \Illuminate\Support\Str::limit($log->error, 160) }}</span>@endif</td>
                            <td><x-admin.status :status="$log->status" :label="\App\Models\EmailLog::STATUSES[$log->status] ?? $log->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-admin.pagination :paginator="$logs" />
    @endif
</x-admin.layout>
