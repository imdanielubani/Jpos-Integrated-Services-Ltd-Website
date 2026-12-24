@php($gate = \App\Content\PageContent::section('spirits.age', 'gate'))
<x-layouts.app :seo="$seo" page="Spirits age check">
    <div class="bg-cream px-2 pt-2 pb-2 sm:px-3 sm:pt-3">
        <section class="grain relative isolate flex min-h-[calc(100svh-1rem)] items-center overflow-hidden rounded-frame bg-cask text-cream" data-surface="dark" aria-labelledby="age-title">
            <div class="absolute inset-0 -z-10" aria-hidden="true">
                <x-ui.picture :src="$gate['image']['src']" alt="" sizes="100vw" loading="eager" fetchpriority="high" class="h-full w-full object-cover opacity-30" />
                <div class="absolute inset-0 bg-linear-to-t from-cask via-cask/80 to-cask/40"></div>
            </div>
            <div class="container-site py-32">
                <div class="mx-auto max-w-xl text-center">
                    <p class="eyebrow text-brass">{{ $gate['eyebrow'] }}</p>
                    <h1 id="age-title" class="mt-6 text-display">{{ $gate['title'] }}</h1>
                    <p class="mt-6 text-lead text-cream/80">{{ $gate['intro'] }}</p>

                    <form method="POST" action="{{ route('spirits.age.confirm') }}" class="mt-10">
                        @csrf
                        <input type="hidden" name="redirect" value="{{ $redirect }}">
                        <div class="flex flex-col justify-center gap-3 sm:flex-row">
                            <button type="submit" name="confirm" value="yes" class="btn-brass min-h-14 px-8">{{ $gate['yes'] }}</button>
                            <button type="submit" name="confirm" value="no" class="btn-outline-light min-h-14 px-8">{{ $gate['no'] }}</button>
                        </div>
                    </form>

                    <p class="mx-auto mt-10 max-w-md text-xs leading-relaxed text-cream/65">
                        Confirming stores a small cookie for {{ config('jpos.spirits.age_cookie_days') }} days so we do not ask again. {{ config('jpos.spirits.responsible_drinking') }}
                    </p>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
