@php $editing = $post->exists; @endphp

<x-admin.layout :title="$editing ? $post->title : 'Write article'" section="content" :heading="$editing ? $post->title : 'Write an article'" subheading="Write in plain text. Facts, figures and claims must be ones the business can stand behind.">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>
    <a href="{{ route('admin.posts.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> All articles</a>

    <form method="POST" action="{{ $editing ? route('admin.posts.update', $post) : route('admin.posts.store') }}" class="grid gap-4 lg:grid-cols-3" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif
        <datalist id="categories">@foreach ($categories as $category)<option value="{{ $category }}"></option>@endforeach</datalist>

        <div class="space-y-4 lg:col-span-2">
            <section class="card space-y-4">
                <x-admin.field name="title" label="Title" :value="$post->title" required />
                <x-admin.field name="slug" label="Web address" :value="$post->slug" help="Leave empty to build it from the title." />
                <x-admin.field name="excerpt" label="Summary" type="textarea" rows="2" :value="$post->excerpt" required help="Shown on the Insights page and in search results." />
                <x-admin.field name="body" label="Article" type="textarea" rows="20" :value="$body" required class="font-mono text-sm" />
                <div class="rounded-xl bg-cream px-4 py-3 text-sm text-ink/75">
                    <p class="font-medium text-ink">Formatting</p>
                    <p class="mt-1">Leave a blank line between paragraphs. Start a line with <code>## </code> for a heading and <code>- </code> for a bullet point.</p>
                </div>
            </section>
            <section class="card"><x-admin.photo-list :photos="$photos" folder="insights" :max="1" label="Cover photo" /></section>
        </div>

        <aside class="space-y-4">
            <section class="card space-y-4 lg:sticky lg:top-4">
                <h3 class="text-lg">Publishing</h3>
                <x-admin.field name="status" label="Status" type="select" :options="\App\Models\Post::STATUSES" :value="$post->status" />
                <x-admin.field name="published_at" label="Publication date" type="date" :value="$post->published_at?->format('Y-m-d')" required help="A published article with a future date goes live on that day." />
                <x-admin.field name="category" label="Category" :value="$post->category" list="categories" required />
                <button type="submit" class="btn-primary w-full">{{ $editing ? 'Save article' : 'Create article' }}</button>
                @if ($editing)
                    <a href="{{ route('admin.posts.preview', $post) }}" target="_blank" rel="noopener" class="btn-light w-full"><x-ui.icon name="eye" :size="16" /> Preview saved version</a>
                    <p class="text-xs text-ink/60">{{ $post->reading_minutes }} {{ \Illuminate\Support\Str::plural('minute', $post->reading_minutes) }} to read</p>
                @endif
            </section>
        </aside>
    </form>

    @if ($editing)
        <section class="card mt-4 max-w-md" x-data="confirmAction">
            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}">
                @csrf @method('DELETE')
                <button type="button" class="btn-danger" x-on:click="ask($event)"><x-ui.icon name="trash" :size="16" /> Delete article</button>
            </form>
            <x-admin.confirm title="Delete this article?">It is removed from the website straight away. You can restore it later.</x-admin.confirm>
        </section>
    @endif
</x-admin.layout>
