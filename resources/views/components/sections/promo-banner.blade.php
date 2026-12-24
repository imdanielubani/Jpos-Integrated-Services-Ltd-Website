{{-- Homepage promotion strip, shown only while a banner is scheduled live. --}}
@php $banner = \App\Content\Banners::live('home_promo'); @endphp

@if ($banner)
    <div class="bg-cream px-2 pt-2 sm:px-3 sm:pt-3">
        <aside class="grain relative isolate overflow-hidden rounded-frame bg-ink text-cream" data-surface="dark" aria-label="{{ $banner['title'] }}">
            @if ($banner['image'])
                <div class="absolute inset-0 -z-10" aria-hidden="true">
                    <x-ui.picture :src="$banner['image']" alt="" sizes="100vw" class="h-full w-full object-cover opacity-30" />
                </div>
            @endif
            <div class="container-site flex flex-col gap-5 py-8 sm:flex-row sm:items-center sm:justify-between lg:py-10">
                <div class="max-w-2xl">
                    <p class="font-display text-heading text-cream">{{ $banner['title'] }}</p>
                    @if ($banner['description'])<p class="mt-2 text-cream/80">{{ $banner['description'] }}</p>@endif
                </div>
                @if ($banner['link_url'])
                    <a href="{{ $banner['link_url'] }}" class="btn-brass shrink-0" @if (str_starts_with($banner['link_url'], 'https://')) target="_blank" rel="noopener" @endif>
                        {{ $banner['link_label'] ?: 'Find out more' }} <x-ui.icon name="arrow-right" :size="16" />
                    </a>
                @endif
            </div>
        </aside>
    </div>
@endif
