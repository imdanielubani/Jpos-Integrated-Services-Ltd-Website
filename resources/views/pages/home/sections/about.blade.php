@php
    $services = collect(range(1, 4))->map(fn (int $i): array => ['title' => $text["item{$i}_title"], 'text' => $text["item{$i}_text"]])->all();
    $instagram = collect(range(1, 5))->map(fn (int $i): array => $text["instagram{$i}"])->all();
@endphp

<section class="section-y overflow-hidden bg-white" aria-labelledby="about-title">
    <div class="container-site">
        <div class="grid-site items-center gap-y-14">
            {{-- Layered photographs --}}
            <div class="relative col-span-full lg:col-span-6" aria-hidden="true">
                <div class="media-zoom aspect-[4/5] w-[78%] overflow-hidden rounded-md" data-parallax="0.06">
                    <x-ui.picture :src="$text['photo_main']['src']" alt="" sizes="(min-width: 1024px) 36vw, 78vw" class="h-full w-full object-cover" />
                </div>
                <div class="absolute right-0 bottom-[-8%] aspect-[3/4] w-[46%] overflow-hidden rounded-md ring-8 ring-white" data-parallax="-0.08">
                    <x-ui.picture :src="$text['photo_small']['src']" alt="" sizes="(min-width: 1024px) 22vw, 46vw" class="h-full w-full object-cover" />
                </div>
                <p class="absolute top-6 right-[8%] max-w-[11rem] rounded-sm bg-ink px-4 py-3 text-sm leading-snug text-cream shadow-lift">
                    <span class="block font-display text-lg text-brass">{{ $text['badge_title'] }}</span>
                    {{ $text['badge_text'] }}
                </p>
            </div>

            {{-- Introduction --}}
            <div class="col-span-full lg:col-span-5 lg:col-start-8">
                <p class="eyebrow mb-5 text-brass-dark" data-reveal>{{ $text['eyebrow'] }}</p>
                <h2 id="about-title" class="text-display" data-reveal="lines">{{ $text['title'] }}</h2>
                <div class="mt-7 space-y-4 text-lead text-ink/80" data-reveal>
                    @foreach (\App\Support\TextList::paragraphs($text['intro']) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <dl class="mt-10 grid gap-x-8 gap-y-6 border-t border-border pt-8 sm:grid-cols-2" data-stagger="0.08">
                    @foreach ($services as $service)
                        <div data-reveal-item>
                            <dt class="font-display text-xl text-ink">{{ $service['title'] }}</dt>
                            <dd class="mt-1.5 text-sm leading-relaxed text-ink/75">{{ $service['text'] }}</dd>
                        </div>
                    @endforeach
                </dl>

                <a href="{{ route('about') }}" class="btn-outline mt-10" data-reveal>{{ $text['button'] }} <x-ui.icon name="arrow-right" :size="16" /></a>
            </div>
        </div>

        @if ($testimonials->isNotEmpty())
            {{-- Verified guest and client testimonials --}}
            <div class="mt-28 border-t border-border pt-16 lg:mt-36" aria-labelledby="testimonials-title">
                <h3 id="testimonials-title" class="eyebrow text-brass-dark" data-reveal>{{ $text['reviews_eyebrow'] }}</h3>
                <ul @class([
                    'mt-10 grid gap-10',
                    'lg:grid-cols-2' => $testimonials->count() === 2,
                    'lg:grid-cols-3' => $testimonials->count() >= 3,
                ]) data-stagger="0.12">
                    @foreach ($testimonials->take(3) as $testimonial)
                        <li data-reveal-item>
                            <figure class="flex h-full flex-col">
                                <blockquote class="font-display text-heading leading-snug text-ink">
                                    <p>&ldquo;{{ $testimonial->quote }}&rdquo;</p>
                                </blockquote>
                                <figcaption class="mt-6 text-sm text-ink/75">
                                    <span class="font-semibold text-ink">{{ $testimonial->name }}</span>
                                    @if ($testimonial->context)<span class="block">{{ $testimonial->context }}</span>@endif
                                </figcaption>
                            </figure>
                        </li>
                    @endforeach
                </ul>
            </div>
        @else
            {{-- Instagram band, shown until verified testimonials are added --}}
            <div class="mt-28 lg:mt-36" data-reveal>
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="eyebrow text-brass-dark">{{ $text['instagram_eyebrow'] }}</p>
                        <p class="mt-3 font-display text-title text-ink">{{ $text['instagram_title'] }}</p>
                    </div>
                    <a href="{{ config('jpos.social.instagram') }}" target="_blank" rel="noopener" class="btn-outline shrink-0">
                        <x-ui.icon name="instagram" :size="18" /> {{ $text['instagram_button'] }}<span class="sr-only"> (opens in a new tab)</span>
                    </a>
                </div>
                <ul class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-5" aria-label="Photographs from our apartments">
                    @foreach ($instagram as $photo)
                        <li @class(['hidden lg:block' => $loop->iteration === 5])>
                            <a href="{{ config('jpos.social.instagram') }}" target="_blank" rel="noopener" class="group relative block aspect-square overflow-hidden rounded-sm bg-ink">
                                <span class="media-zoom block h-full">
                                    <x-ui.picture :src="$photo['src']" :alt="$photo['alt']" sizes="(min-width: 1024px) 18vw, (min-width: 640px) 30vw, 48vw" class="h-full w-full object-cover" />
                                </span>
                                <span class="absolute inset-0 flex items-center justify-center bg-ink/0 text-cream opacity-0 transition-all duration-500 group-hover:bg-ink/40 group-hover:opacity-100" aria-hidden="true">
                                    <x-ui.icon name="instagram" :size="24" />
                                </span>
                                <span class="sr-only">View on Instagram (opens in a new tab)</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</section>
