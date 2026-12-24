@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout title="System" section="settings" heading="Settings" subheading="Backups and a health check of how the server is set up.">
    <x-slot:subnav><x-admin.settings-nav /></x-slot:subnav>

    <div class="grid gap-4 xl:grid-cols-[1.2fr_1fr]">
        <section class="card">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-lg">Backups</h3>
                    <p class="text-sm text-ink/65">Database and uploaded media. A backup runs every night at 02:30 and the newest {{ $keep }} are kept.</p>
                </div>
                <form method="POST" action="{{ route('admin.system.backup') }}">@csrf<button type="submit" class="btn-primary">Back up now</button></form>
            </div>
            @if ($backups->isEmpty())
                <x-admin.empty title="No backups yet">Create the first one now, or wait for tonight's.</x-admin.empty>
            @else
                <ul class="mt-4 divide-y divide-mist">
                    @foreach ($backups as $backup)
                        <li class="flex flex-wrap items-center gap-3 py-2.5 text-sm">
                            <span class="min-w-0 flex-1">{{ \Carbon\CarbonImmutable::createFromTimestamp($backup['created'])->timezone($tz)->format('j M Y, H:i') }}
                                <span class="block text-xs text-ink/60">{{ number_format($backup['size'] / 1_048_576, 1) }} MB</span></span>
                            <a href="{{ route('admin.system.download', $backup['name']) }}" class="btn-light">Download</a>
                            <div x-data="confirmAction">
                                <form method="POST" action="{{ route('admin.system.destroy', $backup['name']) }}">
                                    @csrf @method('DELETE')<button type="button" class="btn-ghost text-danger" x-on:click="ask($event)">Delete</button>
                                </form>
                                <x-admin.confirm title="Delete this backup?">The file is removed from the server for good.</x-admin.confirm>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
            <p class="mt-4 rounded-xl bg-cream px-4 py-3 text-sm text-ink/75">Backups include team accounts with their encrypted passwords. Store downloads somewhere private. To restore, upload the file to the server and run <code>php artisan jpos:restore-backup</code> with its name.</p>
        </section>

        <div class="space-y-4">
            <section class="card">
                <h3 class="text-lg">Health check</h3>
                <ul class="mt-3 space-y-2.5">
                    @foreach ($checks as $check)
                        <li class="flex items-start gap-2.5 text-sm">
                            <span @class(['mt-0.5 grid size-5 shrink-0 place-items-center rounded-full', 'bg-success/15 text-success' => $check['ok'], 'bg-warning/15 text-warning' => ! $check['ok']])>
                                <x-ui.icon :name="$check['ok'] ? 'check' : 'alert'" :size="12" />
                            </span>
                            <span><span class="font-medium">{{ $check['label'] }}</span><span class="sr-only">{{ $check['ok'] ? ': fine' : ': needs attention' }}</span>
                                <span class="block text-ink/65">{{ $check['detail'] }}</span></span>
                        </li>
                    @endforeach
                </ul>
            </section>
            <section class="card">
                <h3 class="text-lg">Server</h3>
                <dl class="mt-3 grid grid-cols-2 gap-y-2 text-sm">
                    @foreach ($facts as $label => $value)<dt class="text-ink/65">{{ $label }}</dt><dd>{{ $value }}</dd>@endforeach
                </dl>
                <form method="POST" action="{{ route('admin.system.clear-cache') }}" class="mt-4">@csrf<button type="submit" class="btn-light">Clear website cache</button></form>
            </section>
        </div>
    </div>
</x-admin.layout>
