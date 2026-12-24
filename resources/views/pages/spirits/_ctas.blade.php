{{-- Three trade routes. Optional $brandSlug preselects a brand on the quote form. --}}
@php
    $r = \App\Content\PageContent::section('spirits.index', 'routes');
    $routes = [
        ['url' => route('spirits.quote', isset($brandSlug) ? ['brand' => $brandSlug] : []), 'icon' => 'clipboard', 'title' => $r['item1_title'], 'text' => $r['item1_text']],
        ['url' => route('spirits.distributor'), 'icon' => 'briefcase', 'title' => $r['item2_title'], 'text' => $r['item2_text']],
        ['url' => route('spirits.trade'), 'icon' => 'key', 'title' => $r['item3_title'], 'text' => $r['item3_text']],
    ];
@endphp

<ul class="grid gap-3 md:grid-cols-3" data-stagger="0.08">
    @foreach ($routes as $route)
        <li data-reveal-item>
            <a href="{{ $route['url'] }}" class="group flex h-full flex-col rounded-md bg-cream/[0.04] p-7 ring-1 ring-cream/10 transition-colors duration-500 hover:bg-cream/[0.08] hover:ring-brass/40">
                <x-ui.icon :name="$route['icon']" :size="24" class="text-brass" />
                <span class="mt-8 font-display text-2xl text-cream">{{ $route['title'] }}</span>
                <span class="mt-2 text-sm text-cream/70">{{ $route['text'] }}</span>
                <span class="mt-auto inline-flex items-center gap-2 pt-8 text-sm font-semibold text-brass">{{ $r['start'] }} <x-ui.icon name="arrow-right" :size="16" class="transition-transform duration-500 group-hover:translate-x-1" /></span>
            </a>
        </li>
    @endforeach
</ul>
