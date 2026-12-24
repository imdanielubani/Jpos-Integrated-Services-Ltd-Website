@props([
    'title',
    'eyebrow' => null,
    'intro' => null,
    'breadcrumbs' => [],
    'tone' => 'dark',    // dark (ink) or light (cream)
    'image' => null,     // optional background image stem from public/images
    'titleId' => 'page-title',
])

<div class="bg-cream px-2 pt-2 sm:px-3 sm:pt-3">
<section @class([
    'relative isolate overflow-hidden rounded-frame',
    'bg-ink text-cream grain' => $tone === 'dark',
    'bg-white text-ink ring-1 ring-border' => $tone === 'light',
]) @if ($tone === 'dark') data-surface="dark" @endif aria-labelledby="{{ $titleId }}">
    @if ($image)
        <div class="absolute inset-0" aria-hidden="true">
            <x-ui.picture :src="$image" alt="" sizes="100vw" class="h-full w-full object-cover opacity-35" loading="eager" fetchpriority="high" />
            <div class="absolute inset-0 bg-linear-to-t from-ink via-ink/70 to-ink/30"></div>
        </div>
    @endif

    <div class="container-site relative pt-32 pb-16 lg:pt-44 lg:pb-24">
        @if ($breadcrumbs)
            <x-ui.breadcrumbs :items="$breadcrumbs" :tone="$tone" class="mb-10 lg:mb-14" data-reveal />
        @endif

        <div class="grid-site">
            <div class="col-span-full lg:col-span-7">
                @if ($eyebrow)
                    <p @class(['eyebrow mb-5', 'text-brass' => $tone === 'dark', 'text-brass-dark' => $tone === 'light']) data-reveal>{{ $eyebrow }}</p>
                @endif
                <h1 id="{{ $titleId }}" class="text-display" data-reveal="lines">{{ $title }}</h1>
            </div>
            @if ($intro)
                <p @class([
                    'col-span-full mt-6 text-lead lg:col-span-4 lg:col-start-9 lg:mt-0 lg:self-end',
                    'text-cream/75' => $tone === 'dark',
                    'text-ink/75' => $tone === 'light',
                ]) data-reveal>{{ $intro }}</p>
            @endif
        </div>

        {{ $slot }}
    </div>
</section>
</div>
