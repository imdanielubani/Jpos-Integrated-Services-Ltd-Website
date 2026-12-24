@props(['surface' => 'light'])

@php
    $overlay = $surface === 'hero';
    $items = \App\Support\Navigation::primary();
@endphp

<header
    x-data="siteHeader({ overlay: @js($overlay) })"
    x-on:scroll.window.passive="onScroll()"
    x-on:keydown.escape.window="closeAll()"
    :class="{ 'is-scrolled': scrolled, 'is-hidden': hidden && !menuOpen }"
    @class([
        'site-header inset-x-0 top-0 z-50 text-cream',
        'fixed' => $overlay,
        'sticky bg-ink' => ! $overlay,
    ])
    data-surface="dark">
    <div class="container-site flex h-20 items-center justify-between gap-6 lg:h-24">
        <a href="{{ route('home') }}" class="tap -my-2 flex items-center py-2 text-brass transition-opacity duration-300 hover:opacity-85"
           aria-label="{{ config('jpos.name') }} — home">
            <x-brand.logo class="hidden w-36 sm:block xl:w-40" />
            <x-brand.logo variant="mark" class="w-24 sm:hidden" />
        </a>

        <nav aria-label="Main" class="hidden lg:block" x-on:click.outside="closeAll()">
            <ul class="flex items-center gap-1 xl:gap-2">
                @foreach ($items as $index => $item)
                    @php($active = request()->routeIs($item['active']))
                    <li class="relative"
                        @if ($item['children']) x-on:mouseenter="openMenu({{ $index }})" x-on:mouseleave="closeMenu({{ $index }})" @endif>
                        @if ($item['children'])
                            <div class="flex items-center">
                                <a href="{{ route($item['route']) }}"
                                   @if ($active) aria-current="page" @endif
                                   @class(['nav-link', 'is-active' => $active])>{{ $item['label'] }}</a>
                                <button type="button" class="tap -ml-2 flex items-center justify-center text-cream/70 transition-colors hover:text-brass"
                                        x-on:click="toggleMenu({{ $index }})"
                                        :aria-expanded="open === {{ $index }}"
                                        aria-controls="nav-panel-{{ $index }}">
                                    <span class="sr-only">{{ $item['label'] }} menu</span>
                                    <x-ui.icon name="chevron-down" :size="16" class="transition-transform duration-300" ::class="open === {{ $index }} && 'rotate-180'" />
                                </button>
                            </div>
                            <div id="nav-panel-{{ $index }}"
                                 x-show="open === {{ $index }}" x-cloak
                                 x-transition:enter="transition duration-300 ease-out"
                                 x-transition:enter-start="opacity-0 translate-y-2"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition duration-150 ease-in"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0"
                                 x-on:focusout="if (!$el.contains($event.relatedTarget)) closeAll()"
                                 class="absolute top-full left-0 pt-3">
                                <ul class="min-w-64 rounded-sm border border-cream/10 bg-ink/98 p-2 shadow-lift backdrop-blur">
                                    @foreach ($item['children'] as $child)
                                        <li>
                                            <a href="{{ $child['url'] }}" class="group flex items-start justify-between gap-6 rounded-xs px-4 py-3 transition-colors hover:bg-cream/5">
                                                <span>
                                                    <span class="block text-sm font-medium text-cream group-hover:text-brass">{{ $child['label'] }}</span>
                                                    @isset($child['note'])
                                                        <span class="mt-0.5 block text-xs text-cream/70">{{ $child['note'] }}</span>
                                                    @endisset
                                                </span>
                                                <x-ui.icon name="arrow-up-right" :size="16" class="mt-0.5 text-brass opacity-0 transition-all duration-300 group-hover:translate-x-0.5 group-hover:opacity-100" />
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @else
                            <a href="{{ route($item['route']) }}"
                               @if ($active) aria-current="page" @endif
                               @class(['nav-link', 'is-active' => $active])>{{ $item['label'] }}</a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ route('apartments.index') }}" class="btn-brass hidden sm:inline-flex">
                Book a Stay
            </a>
            <button type="button"
                    class="tap relative -mr-2 flex items-center justify-center lg:hidden"
                    x-on:click="menuOpen = !menuOpen"
                    :aria-expanded="menuOpen.toString()"
                    aria-controls="mobile-menu">
                <span class="sr-only" x-text="menuOpen ? 'Close menu' : 'Open menu'">Open menu</span>
                <span class="menu-icon" :class="menuOpen && 'is-open'" aria-hidden="true"><span></span><span></span><span></span></span>
            </button>
        </div>
    </div>

    <template x-teleport="body">
        <div id="mobile-menu"
             x-show="menuOpen" x-cloak
             x-trap.inert.noscroll="menuOpen"
             x-on:keydown.escape="menuOpen = false"
             x-transition:enter="transition duration-500 ease-out"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition duration-300 ease-in"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="mobile-menu fixed inset-0 z-[60] flex flex-col overflow-y-auto bg-ink text-cream lg:hidden"
             :class="menuOpen && 'is-open'"
             role="dialog" aria-modal="true" aria-label="Site menu" data-surface="dark">
            <div class="container-site flex h-20 shrink-0 items-center justify-between">
                <a href="{{ route('home') }}" class="tap flex items-center text-brass" aria-label="{{ config('jpos.name') }} — home">
                    <x-brand.logo variant="mark" class="w-24" />
                </a>
                <button type="button" class="tap -mr-2 flex items-center justify-center" x-on:click="menuOpen = false">
                    <span class="sr-only">Close menu</span>
                    <x-ui.icon name="close" :size="26" />
                </button>
            </div>

            <nav aria-label="Main" class="container-site flex-1 pt-6 pb-10">
                <ul class="divide-y divide-cream/10 border-y border-cream/10" x-data="{ section: null }">
                    @foreach ($items as $index => $item)
                        @php($active = request()->routeIs($item['active']))
                        <li class="mobile-menu-item" style="--i: {{ $index }}">
                            @if ($item['children'])
                                <button type="button"
                                        class="flex w-full items-center justify-between py-5 text-left font-display text-[1.75rem] leading-none"
                                        x-on:click="section = section === {{ $index }} ? null : {{ $index }}"
                                        :aria-expanded="(section === {{ $index }}).toString()"
                                        aria-controls="mobile-section-{{ $index }}">
                                    <span @class(['text-brass' => $active])>{{ $item['label'] }}</span>
                                    <x-ui.icon name="plus" :size="22" class="text-brass transition-transform duration-300" ::class="section === {{ $index }} && 'rotate-45'" />
                                </button>
                                <ul id="mobile-section-{{ $index }}" x-show="section === {{ $index }}" x-collapse.duration.400ms x-cloak class="pb-5">
                                    @unless (collect($item['children'])->contains('url', route($item['route'])))
                                        <li>
                                            <a href="{{ route($item['route']) }}" class="flex min-h-11 items-center gap-2 text-base font-medium text-brass">
                                                {{ $item['label'] }} overview <x-ui.icon name="arrow-right" :size="16" />
                                            </a>
                                        </li>
                                    @endunless
                                    @foreach ($item['children'] as $child)
                                        <li><a href="{{ $child['url'] }}" class="flex min-h-11 items-center text-base text-cream/80 hover:text-cream">{{ $child['label'] }}</a></li>
                                    @endforeach
                                </ul>
                            @else
                                <a href="{{ route($item['route']) }}"
                                   @if ($active) aria-current="page" @endif
                                   @class(['flex items-center justify-between py-5 font-display text-[1.75rem] leading-none', 'text-brass' => $active])>
                                    {{ $item['label'] }}
                                    <x-ui.icon name="arrow-right" :size="20" class="text-cream/40" />
                                </a>
                            @endif
                        </li>
                    @endforeach
                </ul>

                <div class="mobile-menu-item mt-10 grid gap-3" style="--i: {{ count($items) }}">
                    <a href="{{ route('apartments.index') }}" class="btn-brass w-full">Book a Stay</a>
                    <a href="{{ \App\Support\WhatsApp::link('Menu') }}" class="btn-outline-light w-full" target="_blank" rel="noopener">
                        <x-ui.icon name="whatsapp" :size="18" /> Chat on WhatsApp
                    </a>
                </div>

                <dl class="mobile-menu-item mt-10 space-y-4 text-sm" style="--i: {{ count($items) + 1 }}">
                    <div>
                        <dt class="eyebrow text-cream/60">Call</dt>
                        <dd class="mt-1"><a class="link-underline" href="tel:{{ preg_replace('/\s+/', '', config('jpos.contact.phone_primary')) }}">{{ config('jpos.contact.phone_primary') }}</a></dd>
                    </div>
                    <div>
                        <dt class="eyebrow text-cream/60">Email</dt>
                        <dd class="mt-1"><a class="link-underline" href="mailto:{{ config('jpos.contact.email') }}">{{ config('jpos.contact.email') }}</a></dd>
                    </div>
                </dl>
            </nav>
        </div>
    </template>
</header>
