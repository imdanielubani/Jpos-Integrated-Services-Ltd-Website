@props(['title', 'heading', 'accent' => null, 'intro' => null])

<!DOCTYPE html>
<html lang="en-NG">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="same-origin">
    <title>{{ $title }} · {{ config('jpos.short_name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('fonts/inter-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-dvh bg-cream">
<main class="grid min-h-dvh lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">
        <section class="flex min-h-dvh flex-col bg-cream px-5 py-8 sm:px-10 sm:py-10 lg:px-14">
            <a href="{{ route('home') }}" class="mx-auto inline-flex items-center gap-2 text-ink" aria-label="{{ config('jpos.name') }} website">
                <x-brand.logo variant="mark" class="w-14" />
            </a>

            <div class="mx-auto my-auto w-full max-w-sm pt-8 sm:pt-10">
                <h1 class="text-center text-[1.875rem] leading-tight sm:text-[2.25rem]">
                    {{ $heading }}@if ($accent) <span class="text-brass-dark">{{ $accent }}</span>@endif
                </h1>
                @if ($intro)
                    <p class="mt-3 text-center text-ink/70">{{ $intro }}</p>
                @endif

                @if (session('status'))
                    <p class="mt-6 rounded-xl border border-success/25 bg-success/8 px-4 py-3 text-sm text-success" role="status">{{ session('status') }}</p>
                @endif

                <div class="mt-8">
                    {{ $slot }}
                </div>
            </div>

            <p class="mt-10 text-center text-xs text-ink/60">
                Private area for the {{ config('jpos.short_name') }} team. Activity is recorded.
            </p>
        </section>

        <aside class="sticky top-0 hidden h-dvh overflow-hidden lg:block" aria-hidden="true">
            <x-ui.picture src="apartments/hero-grey-lounge-wide" alt="" sizes="52vw" class="absolute inset-0 size-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-t from-ink/85 via-ink/20 to-ink/10"></div>
            <div class="absolute top-8 right-8 rounded-2xl bg-ink/45 px-4 py-3 text-cream backdrop-blur-md">
                <p class="text-xs tracking-[0.14em] text-brass uppercase">Three divisions</p>
                <p class="mt-1 text-sm">Apartments · Spirits · Real estate</p>
            </div>
            <div class="absolute inset-x-10 bottom-10 text-cream">
                <p class="font-display text-[1.75rem] leading-snug">{{ config('jpos.tagline') }}</p>
                <p class="mt-2 text-sm text-cream/75">{{ config('jpos.name') }}</p>
            </div>
        </aside>
</main>
</body>
</html>
