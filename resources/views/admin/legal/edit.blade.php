@php $drafts = $sections->filter(fn ($s) => $s->draft !== null)->count(); @endphp

<x-admin.layout :title="$meta['title']" section="content" heading="Website content" subheading="Legal text should be reviewed by the company's lawyer before it is published.">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>

    <div class="mb-4 flex flex-wrap gap-2">
        @foreach (\App\Content\LegalPages::PAGES as $key => $item)
            <a href="{{ route('admin.legal.edit', $key) }}" class="subtab-link bg-white" @if ($page === $key) aria-current="page" @endif>{{ $item['title'] }}</a>
        @endforeach
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="space-y-3 lg:col-span-2">
            <x-admin.sortable-list :action="route('admin.legal.publish', $page)" :ids="$sections->pluck('id')" :can="false" id="publish-form">
                @foreach ($sections as $section)
                    @php $text = $section->draft ?? $section->content; @endphp
                    <li class="card p-4 sm:p-5" x-bind:style="`order: ${items.indexOf({{ $section->id }})}`">
                        <div class="flex flex-wrap items-center gap-3">
                            <p class="min-w-0 flex-1 font-medium">{{ $text['heading'] }}</p>
                            @if (! $section->is_enabled)
                                <span class="chip bg-mist text-ink/70">New, unpublished</span>
                            @elseif ($section->hasDraft())
                                <span class="chip bg-warning/15 text-[#7a5410]">Unpublished changes</span>
                            @endif
                            <x-admin.sort-buttons :id="$section->id" :label="$text['heading']" />
                        </div>
                        <p class="mt-2 line-clamp-2 text-sm text-ink/65">{{ \Illuminate\Support\Str::limit($text['body'], 220) }}</p>
                    </li>
                @endforeach
            </x-admin.sortable-list>

            {{-- Edit forms live outside the order form so each saves on its own. --}}
            @foreach ($sections as $section)
                @php
                    $text = $section->draft ?? $section->content;
                    $mine = old('section_id') == $section->id;
                @endphp
                <details class="card p-4 sm:p-5" @if ($errors->any() && $mine) open @endif>
                    <summary class="cursor-pointer font-medium">Edit {{ $text['heading'] }}</summary>
                    <form method="POST" action="{{ route('admin.legal.sections.update', [$page, $section]) }}" class="mt-4 space-y-4">
                        @csrf @method('PUT')
                        <input type="hidden" name="section_id" value="{{ $section->id }}">
                        <x-admin.field name="heading" label="Heading" :value="$text['heading']" :id="'heading-'.$section->id" :use-old="$mine" required />
                        <x-admin.field name="body" label="Text" type="textarea" rows="8" :value="$text['body']" :id="'body-'.$section->id" :use-old="$mine" required />
                        <div class="flex flex-wrap gap-2">
                            <button type="submit" class="btn-primary">Save draft</button>
                            @if ($section->draft !== null && $section->is_enabled)
                                <button type="submit" form="discard-{{ $section->id }}" class="btn-light">Discard draft</button>
                            @endif
                            <button type="submit" form="delete-{{ $section->id }}" class="btn-ghost text-danger">Remove section</button>
                        </div>
                    </form>
                    <form id="discard-{{ $section->id }}" method="POST" action="{{ route('admin.legal.sections.discard', [$page, $section]) }}">@csrf</form>
                    <form id="delete-{{ $section->id }}" method="POST" action="{{ route('admin.legal.sections.destroy', [$page, $section]) }}">@csrf @method('DELETE')</form>
                </details>
            @endforeach

            <details class="card p-4 sm:p-5">
                <summary class="cursor-pointer font-medium">Add a section</summary>
                <form method="POST" action="{{ route('admin.legal.sections.store', $page) }}" class="mt-4 space-y-4">
                    @csrf
                    <x-admin.field name="heading" label="Heading" id="new-heading" :use-old="! old('section_id')" required />
                    <x-admin.field name="body" label="Text" type="textarea" rows="6" id="new-body" :use-old="! old('section_id')" required />
                    <button type="submit" class="btn-primary">Add as draft</button>
                </form>
            </details>
        </div>

        <aside class="space-y-4">
            <section class="card space-y-3 lg:sticky lg:top-4">
                <h3 class="text-lg">Publish</h3>
                <p class="text-sm text-ink/70">{{ $drafts ? $drafts.' '.\Illuminate\Support\Str::plural('section', $drafts).' with unpublished changes.' : 'Everything is published.' }} Publishing also saves the section order and sets the page's update date to today.</p>
                <a href="{{ route('admin.legal.preview', $page) }}" target="_blank" rel="noopener" class="btn-light w-full"><x-ui.icon name="eye" :size="16" /> Preview with drafts</a>
                <button type="submit" form="publish-form" class="btn-primary w-full">Publish changes</button>
                <a href="{{ route($meta['route']) }}" target="_blank" rel="noopener" class="block text-center text-sm text-ink/70 underline">View the live page</a>
            </section>
            <section class="card">
                <h3 class="text-lg">Formatting</h3>
                <p class="mt-2 text-sm text-ink/70">Blank line between paragraphs, <code>- </code> for bullet points and <code>**words**</code> for bold. These fill in from the settings:</p>
                <dl class="mt-3 space-y-1.5 text-sm">
                    @foreach ($placeholders as $code => $meaning)
                        <div class="flex gap-2"><dt><code>{{ $code }}</code></dt><dd class="text-ink/65">{{ $meaning }}</dd></div>
                    @endforeach
                </dl>
            </section>
        </aside>
    </div>
</x-admin.layout>
