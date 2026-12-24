@php
    $tz = config('jpos.admin.timezone');
    $old = $log->old_values ?? [];
    $new = $log->new_values ?? [];
    $keys = collect(array_keys($old))->merge(array_keys($new))->unique()->values();
    $show = fn ($v) => is_scalar($v) || $v === null ? (string) ($v === null ? 'empty' : (is_bool($v) ? ($v ? 'yes' : 'no') : $v)) : json_encode($v, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
@endphp

<x-admin.layout title="Audit entry" section="settings" heading="Settings" subheading="One entry in the audit trail.">
    <x-slot:subnav><x-admin.settings-nav /></x-slot:subnav>
    <a href="{{ url()->previous() === url()->current() ? route('admin.audit.index') : url()->previous() }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> Audit log</a>

    <div class="grid gap-4 lg:grid-cols-3">
        <section class="card lg:col-span-2">
            <h3 class="text-lg">{{ $log->description }}</h3>
            @if ($keys->isEmpty())
                <p class="mt-3 text-sm text-ink/65">No values were recorded for this entry.</p>
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="data-table min-w-[36rem]">
                        <thead><tr><th scope="col">Field</th><th scope="col">Before</th><th scope="col">After</th></tr></thead>
                        <tbody>
                            @foreach ($keys as $key)
                                <tr>
                                    <td class="font-medium">{{ $key }}</td>
                                    <td class="max-w-xs"><pre class="whitespace-pre-wrap break-words font-sans text-sm text-ink/70">{{ array_key_exists($key, $old) ? $show($old[$key]) : '' }}</pre></td>
                                    <td class="max-w-xs"><pre class="whitespace-pre-wrap break-words font-sans text-sm">{{ array_key_exists($key, $new) ? $show($new[$key]) : '' }}</pre></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
        <aside class="card">
            <dl class="space-y-3 text-sm">
                <div><dt class="text-xs text-ink/60">When</dt><dd>{{ $log->created_at->timezone($tz)->format('j F Y, H:i:s') }} Lagos time</dd></div>
                <div><dt class="text-xs text-ink/60">Who</dt><dd>{{ $log->user_name ?? 'System' }}</dd></div>
                <div><dt class="text-xs text-ink/60">Module and action</dt><dd>{{ $log->module }} · {{ $log->action }}</dd></div>
                @if ($log->auditable_type)<div><dt class="text-xs text-ink/60">Record</dt><dd>{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</dd></div>@endif
                <div><dt class="text-xs text-ink/60">IP address</dt><dd>{{ $log->ip_address ?? 'Not recorded' }}</dd></div>
                <div><dt class="text-xs text-ink/60">Browser</dt><dd class="break-words text-ink/70">{{ $log->user_agent ?? 'Not recorded' }}</dd></div>
            </dl>
            <p class="mt-4 text-xs text-ink/60">Passwords, tokens and similar secrets are never stored and show as [hidden].</p>
        </aside>
    </div>
</x-admin.layout>
