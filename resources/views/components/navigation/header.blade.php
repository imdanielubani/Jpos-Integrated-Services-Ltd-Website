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
            {{ $mobile ?? '' }}
        </div>
    </div>
</header>
