<x-layouts.app :seo="$seo" page="Spirits age check">
    <div class="bg-cream px-2 pt-2 pb-2 sm:px-3 sm:pt-3">
        <section class="grain relative isolate flex min-h-[calc(100svh-1rem)] items-center overflow-hidden rounded-frame bg-cask text-cream" data-surface="dark" aria-labelledby="age-title">
            <div class="absolute inset-0 -z-10" aria-hidden="true">
                <x-ui.picture src="spirits/band-neft-pour" alt="" sizes="100vw" loading="eager" fetchpriority="high" class="h-full w-full object-cover opacity-30" />
                <div class="absolute inset-0 bg-linear-to-t from-cask via-cask/80 to-cask/40"></div>
            </div>
            <div class="container-site py-32">
                <div class="mx-auto max-w-xl text-center">
                    <p class="eyebrow text-brass">Premium Spirits <span class="mx-2 text-brass/50" aria-hidden="true">·</span> Trade only</p>
                    <h1 id="age-title" class="mt-6 text-display">Are you {{ config('jpos.spirits.minimum_age') }} or over?</h1>
                    <p class="mt-6 text-lead text-cream/80">Our spirits portfolio is for trade buyers of legal drinking age. Please confirm your age to continue.</p>

                    <form method="POST" action="{{ route('spirits.age.confirm') }}" class="mt-10">
                        @csrf
                        <input type="hidden" name="redirect" value="{{ $redirect }}">
                        <div class="flex flex-col justify-center gap-3 sm:flex-row">
                            <button type="submit" name="confirm" value="yes" class="btn-brass min-h-14 px-8">Yes, I am {{ config('jpos.spirits.minimum_age') }} or over</button>
                            <button type="submit" name="confirm" value="no" class="btn-outline-light min-h-14 px-8">No, I am under {{ config('jpos.spirits.minimum_age') }}</button>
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
