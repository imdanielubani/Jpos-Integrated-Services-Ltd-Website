@props([
    'title',
    'section' => 'overview',   // the active module tab
    'heading' => null,         // banner heading; defaults to the greeting
    'subheading' => null,
    'banner' => 'apartments/band-green-lounge-wide',
])

@php
    $user = auth()->user();
    $now = now(config('jpos.admin.timezone', 'Africa/Lagos'));
    $greeting = match (true) {
        $now->hour < 12 => 'Good morning',
        $now->hour < 17 => 'Good afternoon',
        default => 'Good evening',
    };
    $roleName = $user->getRoleNames()->first();
    // A name that is just the role (such as "Super Admin") is shown whole.
    $firstName = $user->name === $roleName ? $user->name : (\Illuminate\Support\Str::before(trim($user->name), ' ') ?: $user->name);
    $tabs = \App\Admin\AdminNavigation::for($user);
    $unread = $user->unreadNotifications()->count();
@endphp

<!DOCTYPE html>
<html lang="en-NG">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="same-origin">
    <title>{{ $title }} · {{ config('jpos.short_name') }} dashboard</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('fonts/inter-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    @stack('head')
</head>
@php
    $alerts = Route::has('admin.notifications.feed') ? [
        'feedUrl' => route('admin.notifications.feed'),
        'since' => now()->toIso8601String(),
        'unread' => $unread,
        'sound' => (bool) $user->alert_sound,
    ] : null;
@endphp
<body class="min-h-dvh bg-cream" @if ($alerts) x-data="liveAlerts(@js($alerts))" @endif>
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-ink focus:px-4 focus:py-2 focus:text-cream">Skip to content</a>

<div class="flex min-h-dvh flex-col">
    <div class="flex-1">
        {{-- Photo banner header --}}
        <header class="relative isolate z-30 bg-ink text-cream">
            <div class="absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
                <x-ui.picture :src="$banner" alt="" sizes="100vw" loading="eager" class="absolute inset-0 size-full object-cover opacity-80" />
                <div class="absolute inset-0 bg-gradient-to-r from-ink/90 via-ink/60 to-ink/25"></div>
            </div>

            <div class="mx-auto flex max-w-[90rem] items-start justify-between gap-4 px-4 pt-4 sm:px-8 sm:pt-6">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-brass" aria-label="Dashboard home">
                    <x-brand.logo variant="mark" class="w-12 sm:w-14" />
                </a>

                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="grid size-10 place-items-center rounded-full bg-cream/12 backdrop-blur-md transition-colors hover:bg-cream/22" title="View website">
                        <x-ui.icon name="globe" :size="18" />
                        <span class="sr-only">View website (opens in a new tab)</span>
                    </a>
                    @if (Route::has('admin.notifications.index'))
                        <div class="relative" x-data="notificationMenu({ latestUrl: @js(route('admin.notifications.latest')) })"
                             x-on:pointerenter="hover($event)" x-on:pointerleave="leave($event)"
                             x-on:keydown.escape.window="hide()" x-on:click.outside="hide()">
                            <a href="{{ route('admin.notifications.index') }}" class="relative grid size-10 place-items-center rounded-full bg-cream/12 backdrop-blur-md transition-colors hover:bg-cream/22" title="Notifications"
                               x-on:click.prevent="toggle()" aria-haspopup="true" x-bind:aria-expanded="open">
                                <x-ui.icon name="bell" :size="18" />
                                <span class="absolute -top-0.5 -right-0.5 grid min-w-5 place-items-center rounded-full bg-brass px-1 text-[0.6875rem] font-semibold text-ink"
                                      x-show="unread > 0" x-text="badge" @if ($unread === 0) style="display: none" @endif>{{ $unread > 99 ? '99+' : $unread }}</span>
                                <span class="sr-only" x-text="'Notifications, ' + unread + ' unread'">Notifications, {{ $unread }} unread</span>
                            </a>

                            <div x-show="open" x-cloak x-transition.origin.top.right
                                 class="absolute right-0 z-40 mt-2 w-[22rem] max-w-[calc(100vw-1.5rem)] overflow-hidden rounded-2xl bg-white text-ink shadow-[0_20px_50px_-20px_rgb(18_23_28/0.45)]">
                                <div class="flex items-center justify-between gap-3 border-b border-mist px-4 py-3">
                                    <p class="font-semibold">Notifications</p>
                                    <form method="POST" action="{{ route('admin.notifications.read-all') }}" x-show="unread > 0">
                                        @csrf
                                        <button type="submit" class="text-sm font-medium text-brass-dark hover:underline">Mark all as read</button>
                                    </form>
                                </div>

                                <div class="max-h-[22rem] overflow-y-auto">
                                    <p class="px-4 py-6 text-center text-sm text-ink/60" x-show="loading && items.length === 0">Loading…</p>
                                    <p class="px-4 py-6 text-center text-sm text-ink/60" x-show="failed">Could not load notifications. Try again in a moment.</p>
                                    <p class="px-4 py-6 text-center text-sm text-ink/60" x-show="! loading && ! failed && items.length === 0">You have no notifications yet.</p>
                                    <ul class="divide-y divide-mist">
                                        <template x-for="item in items" x-bind:key="item.id">
                                            <li>
                                                <a x-bind:href="item.url" class="flex items-start gap-3 px-4 py-3 hover:bg-cream">
                                                    <span class="mt-1.5 size-2 shrink-0 rounded-full" x-bind:class="item.read ? 'bg-transparent' : 'bg-brass'" aria-hidden="true"></span>
                                                    <span class="min-w-0 flex-1">
                                                        <span class="block text-sm" x-bind:class="item.read ? '' : 'font-semibold'" x-text="item.title"></span>
                                                        <span class="block text-sm text-ink/70" x-text="item.body"></span>
                                                        <span class="mt-1 block text-xs text-ink/55"><span x-text="item.when"></span> · <span x-text="item.ago"></span></span>
                                                    </span>
                                                    <span class="sr-only" x-show="! item.read">Unread</span>
                                                </a>
                                            </li>
                                        </template>
                                    </ul>
                                </div>

                                <a href="{{ route('admin.notifications.index') }}" class="block border-t border-mist px-4 py-3 text-center text-sm font-semibold text-ink hover:bg-cream">View all notifications</a>
                            </div>
                        </div>
                    @endif

                    <div class="relative" x-data="{ open: false }" x-on:keydown.escape.window="open = false" x-on:click.outside="open = false">
                        <button type="button" class="grid size-10 place-items-center rounded-full bg-brass text-sm font-semibold text-ink"
                                x-on:click="open = ! open" x-bind:aria-expanded="open" aria-haspopup="true">
                            {{ $user->initials() }}<span class="sr-only">Account menu for {{ $user->name }}</span>
                        </button>
                        <div x-show="open" x-cloak x-transition.origin.top.right
                             class="absolute right-0 z-30 mt-2 w-64 rounded-2xl bg-white p-2 text-ink shadow-[0_20px_50px_-20px_rgb(18_23_28/0.45)]">
                            <div class="px-3 py-2.5">
                                <p class="font-medium">{{ $user->name }}</p>
                                <p class="truncate text-sm text-ink/65">{{ $user->email }}</p>
                                <p class="mt-1 text-xs text-brass-dark">{{ $user->getRoleNames()->implode(', ') }}</p>
                            </div>
                            <hr class="my-1 border-mist">
                            @if (Route::has('admin.account.edit'))
                                <a href="{{ route('admin.account.edit') }}" class="flex min-h-10 items-center gap-2.5 rounded-xl px-3 text-sm hover:bg-cream">
                                    <x-ui.icon name="lock" :size="16" /> Account and security
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex min-h-10 w-full items-center gap-2.5 rounded-xl px-3 text-left text-sm hover:bg-cream">
                                    <x-ui.icon name="logout" :size="16" /> Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mx-auto max-w-[90rem] px-4 pt-6 pb-5 sm:px-8 sm:pt-10 sm:pb-7">
                <p class="flex flex-wrap items-center gap-2 text-sm text-cream/75">
                    {{ $now->format('l, j F Y') }}
                    @if ($roleName)
                        <span class="rounded-full bg-brass/90 px-2.5 py-0.5 text-xs font-semibold text-ink">{{ $roleName }}</span>
                    @endif
                </p>
                <h1 class="mt-1 text-[1.875rem] leading-tight sm:text-[2.75rem]">
                    @if ($heading)
                        {{ $heading }}
                    @else
                        {{ $greeting }},<br class="sm:hidden"> <em class="font-display italic">{{ $firstName }}</em>
                    @endif
                </h1>
                @if ($subheading)
                    <p class="mt-2 max-w-2xl text-cream/80">{{ $subheading }}</p>
                @endif
                @isset($bannerActions)
                    <div class="mt-4 flex flex-wrap items-center gap-2">{{ $bannerActions }}</div>
                @endisset
            </div>

            <nav aria-label="Dashboard sections" class="scrollbar-none mx-auto max-w-[90rem] overflow-x-auto px-2 sm:px-5">
                <ul class="flex min-w-max">
                    @foreach ($tabs as $tab)
                        <li>
                            <a href="{{ $tab['url'] }}" class="tab-link" @if ($tab['key'] === $section) aria-current="page" @endif>{{ $tab['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </header>

        @isset($subnav)
            <nav aria-label="{{ $title }} pages" class="border-b border-mist bg-mist/50">
                <div class="scrollbar-none mx-auto max-w-[90rem] overflow-x-auto px-3 py-2.5 sm:px-7">
                    <ul class="flex min-w-max gap-1">{{ $subnav }}</ul>
                </div>
            </nav>
        @endisset

        <main id="main" class="mx-auto max-w-[90rem] px-3 py-5 sm:px-7 sm:py-8">
            <x-admin.flash />
            {{ $slot }}
        </main>
    </div>

    <p class="border-t border-mist px-2 py-4 text-center text-xs text-ink/55">&copy; {{ now()->year }} {{ config('jpos.name') }}</p>
</div>

@if ($alerts)
    {{-- New activity while the page is open: shown in the corner, with a chime if sound is on. --}}
    <div class="pointer-events-none fixed inset-x-3 bottom-3 z-[100] flex flex-col items-end gap-2 sm:inset-x-auto sm:bottom-5 sm:right-5 sm:w-96" aria-live="polite" x-cloak>
        <template x-for="toast in toasts" x-bind:key="toast.id">
            <div x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="translate-y-2 opacity-0"
                 class="pointer-events-auto flex w-full items-start gap-3 rounded-2xl bg-ink px-4 py-3 text-sm text-cream shadow-[0_18px_40px_-18px_rgb(18_23_28/0.6)]" role="status">
                <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brass text-ink"><x-ui.icon name="bell" :size="13" /></span>
                <a x-bind:href="toast.url" class="min-w-0 flex-1 hover:underline">
                    <span class="block font-semibold" x-text="toast.title"></span>
                    <span class="block text-cream/80" x-text="toast.body"></span>
                </a>
                <button type="button" class="-my-1 -mr-1 grid size-7 shrink-0 place-items-center rounded-full text-cream/70 hover:bg-cream/10 hover:text-cream" x-on:click="dismiss(toast.id)">
                    <x-ui.icon name="close" :size="14" /><span class="sr-only">Dismiss</span>
                </button>
            </div>
        </template>
    </div>
@endif

@stack('scripts')
</body>
</html>
