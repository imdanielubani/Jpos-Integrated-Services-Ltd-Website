@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout title="Banners" section="content" heading="Website content" subheading="Swap a page header photo or run a promotion strip on the homepage, with optional start and end times.">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>

    <x-admin.page-head title="Banners">
        <x-slot:actions><a href="{{ route('admin.banners.create') }}" class="btn-primary"><x-ui.icon name="plus" :size="16" /> Add banner</a></x-slot:actions>
    </x-admin.page-head>

    @if ($banners->isEmpty())
        <x-admin.empty title="No banners">Every page shows its standard header photo, and the homepage has no promotion strip.</x-admin.empty>
    @else
        <ul class="grid gap-3">
            @foreach ($banners as $banner)
                @php
                    $state = match (true) {
                        ! $banner->is_enabled => ['Off', 'bg-mist text-ink/70'],
                        $banner->starts_at?->isFuture() => ['Scheduled', 'bg-info/12 text-info'],
                        $banner->ends_at?->isPast() => ['Ended', 'bg-mist text-ink/70'],
                        default => ['Live', 'bg-success/12 text-success'],
                    };
                @endphp
                <li class="card flex flex-wrap items-center gap-4 p-4 sm:p-4">
                    <div class="h-14 w-24 shrink-0 overflow-hidden rounded-xl bg-ink">
                        @if ($banner->image)<x-ui.picture :src="$banner->image" alt="" sizes="96px" class="size-full object-cover" />@endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="font-medium">{{ $banner->title }}</p>
                        <p class="text-sm text-ink/65">{{ \App\Models\Banner::PLACEMENTS[$banner->placement] ?? $banner->placement }}
                            @if ($banner->starts_at || $banner->ends_at)
                                · {{ $banner->starts_at ? 'from '.$banner->starts_at->timezone($tz)->format('j M, H:i') : '' }} {{ $banner->ends_at ? 'until '.$banner->ends_at->timezone($tz)->format('j M, H:i') : '' }}
                            @endif
                        </p>
                    </div>
                    <span class="chip {{ $state[1] }}">{{ $state[0] }}</span>
                    <a href="{{ route('admin.banners.edit', $banner) }}" class="btn-light"><x-ui.icon name="edit" :size="16" /> Edit</a>
                </li>
            @endforeach
        </ul>
        <p class="mt-3 text-xs text-ink/60">When two banners are live in the same place, the most recently created one is shown.</p>
    @endif
</x-admin.layout>
