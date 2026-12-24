@props(['surface' => 'light'])

@php($items = \App\Support\Navigation::primary())

<header
    x-data="siteHeader()"
    x-on:scroll.window.passive="onScroll()"
    x-on:keydown.escape.window="closeAll()"
    :class="{ 'is-scrolled': scrolled }"
    class="site-header pointer-events-none fixed inset-x-0 top-0 z-50 text-cream"
    data-surface="dark">
    <div class="container-site flex items-start justify-between gap-4 pt-5 lg:pt-7">
        {{-- Logo tile --}}
        <a href="{{ route('home') }}" class="header-tile pointer-events-auto flex h-14 items-center px-4 text-brass lg:h-[3.75rem] lg:px-5"
           aria-label="{{ config('jpos.name') }} home page">
            <x-brand.logo class="hidden w-32 sm:block" />
            <x-brand.logo variant="mark" class="w-20 sm:hidden" />
        </a>

        <div class="pointer-events-auto flex items-stretch gap-2">
            {{-- Navigation pill bar --}}
            <nav aria-label="Main" class="header-tile hidden p-1.5 lg:block" x-on:click.outside="closeAll()">
                <ul class="flex h-full items-center gap-0.5">
                    @foreach ($items as $index => $item)
                        @php($active = $item['active'] && request()->routeIs($item['active']))
                        <li class="relative h-full"
                            @if ($item['children']) x-on:mouseenter="openMenu({{ $index }})" x-on:mouseleave="closeMenu({{ $index }})" @endif>
                            <div @class(['nav-pill', 'is-active' => $active])>
                                <a href="{{ $item['url'] }}" @if ($active) aria-current="page" @endif class="flex h-full items-center gap-2 whitespace-nowrap pl-3 xl:pl-4 {{ $item['children'] ? 'pr-1' : 'pr-3 xl:pr-4' }}">
                                    {{ $item['label'] }}
                                    @if (! empty($item['count']))
                                        <span class="nav-count hidden xl:inline" aria-label="{{ $item['count'] }} listed">{{ str_pad((string) $item['count'], 2, '0', STR_PAD_LEFT) }}</span>
                                    @endif
                                </a>
                                @if ($item['children'])
                                    <button type="button" class="flex h-full w-8 shrink-0 items-center justify-center pr-1 text-cream/70 transition-colors hover:text-brass"
                                            x-on:click="toggleMenu({{ $index }})"
                                            :aria-expanded="(open === {{ $index }}).toString()"
                                            aria-controls="nav-panel-{{ $index }}">
                                        <span class="sr-only">{{ $item['label'] }} menu</span>
                                        <x-ui.icon name="chevron-down" :size="14" class="transition-transform duration-300" ::class="open === {{ $index }} && 'rotate-180'" />
                                    </button>
                                @endif
                            </div>

                            @if ($item['children'])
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
                                    <ul class="header-tile min-w-72 p-2">
                                        @foreach ($item['children'] as $child)
                                            <li>
                                                <a href="{{ $child['url'] }}" class="group flex items-start justify-between gap-6 rounded-sm px-4 py-3 transition-colors hover:bg-cream/[0.06]">
                                                    <span>
                                                        <span class="block text-sm font-medium text-cream group-hover:text-brass">{{ $child['label'] }}</span>
                                                        @isset($child['note'])
                                                            <span class="mt-0.5 block text-xs text-cream/70">{{ $child['note'] }}</span>
                                                        @endisset
                                                    </span>
                                                    <x-ui.icon name="arrow-up-right" :size="16" class="mt-0.5 text-brass opacity-0 transition-all duration-300 group-hover:opacity-100" />
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>

            {{-- Primary action with its arrow tile --}}
            <a href="{{ route('apartments.index') }}" class="header-cta hidden sm:inline-flex">
                <span class="whitespace-nowrap">Book a Stay</span>
                <span class="header-cta-tile" aria-hidden="true"><x-ui.icon name="arrow-right" :size="16" /></span>
            </a>

            {{-- Mobile menu toggle --}}
            <button type="button"
                    class="header-tile flex size-14 items-center justify-center lg:hidden"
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
                <a href="{{ route('home') }}" class="tap flex items-center text-brass" aria-label="{{ config('jpos.name') }} home page">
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
                        @php($active = $item['active'] && request()->routeIs($item['active']))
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
                                    @unless (collect($item['children'])->contains('url', $item['url']))
                                        <li>
                                            <a href="{{ $item['url'] }}" class="flex min-h-11 items-center gap-2 text-base font-medium text-brass">
                                                {{ $item['label'] }} overview <x-ui.icon name="arrow-right" :size="16" />
                                            </a>
                                        </li>
                                    @endunless
                                    @foreach ($item['children'] as $child)
                                        <li><a href="{{ $child['url'] }}" class="flex min-h-11 items-center text-base text-cream/80 hover:text-cream">{{ $child['label'] }}</a></li>
                                    @endforeach
                                </ul>
                            @else
                                <a href="{{ $item['url'] }}"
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
