{{-- Friendly error page inside the site layout. Expects $code, $heading, $text. --}}
<x-layouts.app :seo="new \App\Support\Seo(title: $heading, description: $text, index: false)" page="Error {{ $code }}" :motion="false">
    <div class="bg-cream px-2 pt-2 pb-2 sm:px-3 sm:pt-3">
        <section class="grain relative isolate flex min-h-[80svh] items-center overflow-hidden rounded-frame bg-ink text-cream" data-surface="dark" aria-labelledby="error-title">
            <div class="absolute inset-0 -z-10" aria-hidden="true">
                <x-ui.picture src="apartments/band-skylight-wide" alt="" sizes="100vw" class="h-full w-full object-cover opacity-25" />
                <div class="absolute inset-0 bg-linear-to-t from-ink via-ink/80 to-ink/40"></div>
            </div>
            <div class="container-site py-32">
                <p class="eyebrow text-brass">Error {{ $code }}</p>
                <h1 id="error-title" class="mt-5 max-w-3xl text-display">{{ $heading }}</h1>
                <p class="mt-6 max-w-xl text-lead text-cream/80">{{ $text }}</p>
                <div class="mt-10 flex flex-wrap gap-3">
                    <a href="{{ route('home') }}" class="header-cta inline-flex"><span>Back to home</span><span class="header-cta-tile" aria-hidden="true"><x-ui.icon name="arrow-right" :size="16" /></span></a>
                    <a href="{{ route('apartments.index') }}" class="btn-outline-light min-h-14">Apartments</a>
                    <a href="{{ route('contact') }}" class="btn-outline-light min-h-14">Contact us</a>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
