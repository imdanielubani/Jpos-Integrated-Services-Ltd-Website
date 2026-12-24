@props(['post', 'large' => false])

<article {{ $attributes->class(['group relative flex flex-col']) }}>
    <a href="{{ route('blog.show', $post->slug) }}" class="block overflow-hidden rounded-sm bg-ink" tabindex="-1" aria-hidden="true">
        <div @class(['media-zoom', 'aspect-[16/10] lg:aspect-[21/9]' => $large, 'aspect-[4/3]' => ! $large])>
            <x-ui.picture :src="$post->image" alt="" :sizes="$large ? '100vw' : '(min-width: 1024px) 30vw, 100vw'" class="h-full w-full object-cover" />
        </div>
    </a>
    <div @class(['pt-5', 'max-w-3xl lg:pt-8' => $large])>
        <p class="eyebrow text-brass-dark">{{ $post->category }} <span aria-hidden="true">·</span> {{ $post->reading_minutes }} min read</p>
        <h3 @class(['mt-3', 'text-title' => $large, 'text-heading' => ! $large])><a href="{{ route('blog.show', $post->slug) }}" class="link-underline">{{ $post->title }}</a></h3>
        <p class="mt-3 text-ink/75">{{ $post->excerpt }}</p>
        <p class="mt-4 text-sm text-ink/60"><time datetime="{{ $post->published_at }}">{{ \Carbon\CarbonImmutable::parse($post->published_at)->format('j F Y') }}</time></p>
    </div>
</article>
