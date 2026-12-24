@props([
    'seo',
    'page' => null,          // Human-readable page name, used in WhatsApp greetings
    'surface' => 'light',    // light | dark: colour of the area directly under the header
    'motion' => true,        // Load the motion system for this page
    'spirits' => false,      // Spirits pages carry the responsible-drinking notice
])

<!DOCTYPE html>
<html lang="en-NG" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">document.documentElement.classList.replace('no-js', 'js');</script>

    @include('partials.seo', ['seo' => $seo])

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#12171C">
    @if (filled(config('jpos.seo.search_console_verification')))
        <meta name="google-site-verification" content="{{ config('jpos.seo.search_console_verification') }}">
    @endif

    <link rel="preload" href="{{ asset('fonts/fraunces-latin-500-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/inter-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    @stack('preload')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body @class(['min-h-dvh flex flex-col']) @if ($motion) data-motion @endif data-page="{{ $page ?? $seo->title }}">
    <a href="#main" class="sr-only z-[100] rounded-xs bg-ink px-5 py-3 text-sm font-semibold text-cream focus:not-sr-only focus:fixed focus:top-4 focus:left-4">
        Skip to content
    </a>

    <x-navigation.header :surface="$surface" />

    <x-ui.flash />

    <main id="main" tabindex="-1" class="flex-1 focus:outline-none">
        {{ $slot }}
    </main>

    <x-footer.site-footer :spirits="$spirits" />

    <x-ui.site-extras :page="$page ?? $seo->title" />

    @stack('modals')
    @stack('scripts')
</body>
</html>
