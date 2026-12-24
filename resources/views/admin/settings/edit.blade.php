@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout :title="$group['label']" section="settings" heading="Settings" subheading="Company details, contact information and how the website behaves. Only enter details the business has confirmed.">
    <x-slot:subnav><x-admin.settings-nav /></x-slot:subnav>

    <div class="grid gap-4 lg:grid-cols-3">
        <form method="POST" action="{{ route('admin.settings.update', $key) }}" class="card space-y-4 lg:col-span-2" novalidate>
            @csrf @method('PUT')
            <h3 class="text-lg">{{ $group['label'] }}</h3>
            @foreach ($group['fields'] as $field => $definition)
                <x-admin.field :name="str_replace('.', '__', $field)" :label="$definition['label']" :type="$definition['type']" rows="3"
                    :value="$values[$field]" :help="$definition['help'] ?? null" :required="in_array('required', $definition['rules'], true)" />
            @endforeach
            <button type="submit" class="btn-primary">Save settings</button>
        </form>

        <aside class="card">
            <h3 class="text-lg">Earlier versions</h3>
            @if ($revisions->isEmpty())
                <p class="mt-2 text-sm text-ink/65">These settings still use the values set when the website was installed.</p>
            @else
                <ul class="mt-3 divide-y divide-mist">
                    @foreach ($revisions as $revision)
                        <li class="flex items-center gap-3 py-2.5">
                            <span class="min-w-0 flex-1 text-xs text-ink/70">{{ $revision->created_at->timezone($tz)->format('j M Y, H:i') }}
                                <span class="block">{{ $revision->user?->name ?? 'System' }} · {{ $revision->label }}</span></span>
                            @unless ($loop->first)
                                <form method="POST" action="{{ route('admin.settings.restore', [$key, $revision]) }}">@csrf
                                    <button type="submit" class="btn-ghost px-2 text-xs">Restore</button>
                                </form>
                            @endunless
                        </li>
                    @endforeach
                </ul>
            @endif
        </aside>
    </div>
</x-admin.layout>
