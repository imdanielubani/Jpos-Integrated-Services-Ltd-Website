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
    {{-- Marks that scripts run, and shows the logo preloader on the first page of a visit only. --}}
    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
        (function (d, w) {
            var h = d.documentElement, seen = false;
            h.classList.replace('no-js', 'js');
            try { seen = w.sessionStorage.getItem('jpos.visited') === '1'; } catch (e) {}
            if (seen) return;
            h.classList.add('preloading');
            var done = function () {
                h.classList.add('preloaded');
                try { w.sessionStorage.setItem('jpos.visited', '1'); } catch (e) {}
            };
            w.addEventListener('load', function () { w.setTimeout(done, 250); });
            w.addEventListener('pageshow', function (event) { if (event.persisted) done(); });
            w.setTimeout(done, 3000);
        })(document, window);
    </script>

    @php
        $seo = \App\Content\PageContent::applySeo($seo, request()->route()?->getName());
    @endphp
    @include('partials.seo', ['seo' => $seo])

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="{{ config('jpos.branding.ink') ?: '#12171C' }}">
    @if (filled(config('jpos.seo.search_console_verification')))
        <meta name="google-site-verification" content="{{ config('jpos.seo.search_console_verification') }}">
    @endif

    <link rel="preload" href="{{ asset('fonts/fraunces-latin-500-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/inter-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    @stack('preload')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php
        $brandValues = app(\App\Branding\Branding::class)->forRequest(request());
        $brandCss = \App\Branding\Branding::css($brandValues);
        $brandPreview = request()->hasSession() && session(\App\Branding\Branding::SESSION_PREVIEW) && auth()->user()?->can('branding.manage');
    @endphp
    @if ($brandCss)
        {{-- Brand colours and fonts from the dashboard. Values are checked hex colours and listed fonts only. --}}
        <style>{!! $brandCss !!}</style>
    @endif
    @stack('head')
</head>
<body @class(['min-h-dvh flex flex-col']) @if ($motion) data-motion @endif data-page="{{ $page ?? $seo->title }}">
    <div class="preloader" aria-hidden="true">
        <div class="preloader__inner">
            <x-brand.logo variant="mark" class="preloader__mark" />
            <span class="preloader__bar"></span>
        </div>
    </div>
    <a href="#main" class="sr-only z-[100] rounded-xs bg-ink px-5 py-3 text-sm font-semibold text-cream focus:not-sr-only focus:fixed focus:top-4 focus:left-4">
        Skip to content
    </a>
    @if ($brandPreview)
        <form method="POST" action="{{ route('admin.branding.preview.stop') }}" class="fixed inset-x-0 bottom-0 z-[90] flex flex-wrap items-center justify-center gap-3 bg-brass px-4 py-3 text-sm font-medium text-ink" role="status">
            @csrf
            You are previewing draft branding. Visitors still see the published look.
            <button type="submit" class="rounded-full bg-ink px-4 py-1.5 text-cream">End preview</button>
        </form>
    @endif

    @if (\App\Content\PageContent::previewing())
        <form method="POST" action="{{ route('admin.pages.preview.stop') }}" class="fixed inset-x-0 bottom-0 z-[89] flex flex-wrap items-center justify-center gap-3 bg-brass px-4 py-3 text-sm font-medium text-ink" role="status">
            @csrf
            You are previewing unpublished page changes. Visitors still see the published pages.
            <button type="submit" class="rounded-full bg-ink px-4 py-1.5 text-cream">End preview</button>
        </form>
    @endif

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
