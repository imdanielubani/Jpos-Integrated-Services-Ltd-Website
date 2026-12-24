<x-admin.layout title="Pages" section="content" heading="Website content" subheading="Every page of the website: its wording, banner pictures and video.">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>

    <x-admin.page-head title="Pages" description="Choose a page to change what visitors see on it. Changes stay as drafts until you preview and publish them." />

    <ul class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($pages as $page)
            <li class="card flex flex-col">
                <div class="flex items-start justify-between gap-3">
                    <h3 class="text-lg">{{ $page['label'] }}</h3>
                    @if ($page['drafts'])
                        <span class="chip bg-warning/15 text-[#7a5410]">{{ $page['drafts'] }} unpublished</span>
                    @endif
                </div>
                <p class="mt-1 text-sm text-ink/65">{{ $page['sections'] }} {{ \Illuminate\Support\Str::plural('section', $page['sections']) }}</p>
                <div class="mt-auto flex flex-wrap gap-2 pt-5">
                    <a href="{{ route('admin.pages.edit', $page['key']) }}" class="btn-primary">Edit page</a>
                    <a href="{{ $page['url'] }}" target="_blank" rel="noopener" class="btn-light"><x-ui.icon name="globe" :size="16" /> View<span class="sr-only"> {{ $page['label'] }} (opens in a new tab)</span></a>
                </div>
            </li>
        @endforeach
    </ul>
</x-admin.layout>
