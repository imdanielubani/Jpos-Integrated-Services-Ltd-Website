{{-- Three trade routes. Optional $brandSlug preselects a brand on the quote form. --}}
@php
    $routes = [
        ['url' => route('spirits.quote', isset($brandSlug) ? ['brand' => $brandSlug] : []), 'icon' => 'clipboard', 'title' => 'Request a quote', 'text' => 'Tell us the brands, volumes and venue and our trade team will send pricing and supply terms.'],
        ['url' => route('spirits.distributor'), 'icon' => 'briefcase', 'title' => 'Become a distributor', 'text' => 'For established distributors and wholesalers who want to carry the portfolio in their region.'],
        ['url' => route('spirits.trade'), 'icon' => 'key', 'title' => 'Open a trade account', 'text' => 'For hotels, restaurants, bars and retailers who order regularly and want an account with us.'],
    ];
@endphp

<ul class="grid gap-3 md:grid-cols-3" data-stagger="0.08">
    @foreach ($routes as $route)
        <li data-reveal-item>
            <a href="{{ $route['url'] }}" class="group flex h-full flex-col rounded-md bg-cream/[0.04] p-7 ring-1 ring-cream/10 transition-colors duration-500 hover:bg-cream/[0.08] hover:ring-brass/40">
                <x-ui.icon :name="$route['icon']" :size="24" class="text-brass" />
                <span class="mt-8 font-display text-2xl text-cream">{{ $route['title'] }}</span>
                <span class="mt-2 text-sm text-cream/70">{{ $route['text'] }}</span>
                <span class="mt-auto inline-flex items-center gap-2 pt-8 text-sm font-semibold text-brass">Start <x-ui.icon name="arrow-right" :size="16" class="transition-transform duration-500 group-hover:translate-x-1" /></span>
            </a>
        </li>
    @endforeach
</ul>
