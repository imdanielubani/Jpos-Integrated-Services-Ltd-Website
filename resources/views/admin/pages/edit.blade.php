@php
    use App\Content\HomeSections;
    use App\Content\PageContent;
    use App\Media\PhotoInput;
    $drafts = $rows->whereNotNull('draft')->count();
    $videoUrl = fn (string $path): string => preg_match('#^https?://#', $path) ? $path : asset($path);
@endphp

<x-admin.layout :title="$definition['label']" section="content" heading="Website content" subheading="Every page of the website: its wording, banner pictures and video.">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>

    <a href="{{ route('admin.pages.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> All pages</a>

    <x-admin.page-head :title="$definition['label']" :description="trim(($definition['note'] ?? '').' Leave a field empty to use the standard wording shown in grey.')">
        <x-slot:actions>
            <a href="{{ route('admin.pages.preview', $page) }}" target="_blank" rel="noopener" class="btn-light"><x-ui.icon name="eye" :size="16" /> Preview with drafts</a>
            <form method="POST" action="{{ route('admin.pages.publish', $page) }}">@csrf
                <button type="submit" class="btn-primary" @disabled(! $drafts)>Publish {{ $drafts ?: '' }} {{ $drafts ? \Illuminate\Support\Str::plural('draft', $drafts) : 'changes' }}</button>
            </form>
        </x-slot:actions>
    </x-admin.page-head>

    <div class="grid gap-4 {{ $movable->isNotEmpty() ? 'lg:grid-cols-3' : '' }}">
        @if ($movable->isNotEmpty())
            <section class="card self-start lg:sticky lg:top-4">
                <h3 class="text-lg">Order and visibility</h3>
                <p class="mt-1 text-sm text-ink/65">The hero always comes first. Changes here apply straight away.</p>
                <div class="mt-4">
                    <x-admin.sortable-list :action="route('admin.pages.reorder', $page)" :ids="$movable->pluck('id')">
                        @foreach ($movable as $row)
                            <li class="flex items-center gap-2 rounded-xl border border-mist p-3" x-bind:style="`order: ${items.indexOf({{ $row->id }})}`">
                                <span class="min-w-0 flex-1 text-sm font-medium {{ $row->is_enabled ? '' : 'text-ink/45 line-through' }}">{{ $row->label }}</span>
                                <x-admin.sort-buttons :id="$row->id" :label="$row->label" />
                                <button type="submit" form="toggle-{{ $row->id }}" class="btn-ghost px-2 text-xs">{{ $row->is_enabled ? 'Hide' : 'Show' }}</button>
                            </li>
                        @endforeach
                    </x-admin.sortable-list>
                    @foreach ($movable as $row)
                        <form id="toggle-{{ $row->id }}" method="POST" action="{{ route('admin.pages.toggle', [$page, $row]) }}">@csrf</form>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="space-y-3 {{ $movable->isNotEmpty() ? 'lg:col-span-2' : '' }}">
            @foreach ($rows as $row)
                @php
                    $saved = $row->draft ?? $row->content ?? [];
                    $mine = old('section_id') == $row->id;
                    $fields = PageContent::fields($page, $row->key);
                    $current = PageContent::merge($page, $row->key, $saved);
                @endphp
                <details id="section-{{ $row->key }}" class="card scroll-mt-4 p-4 sm:p-5" @if ($loop->first || ($errors->any() && $mine)) open @endif>
                    <summary class="flex cursor-pointer flex-wrap items-center gap-2 font-medium">
                        {{ $row->label }}
                        @if ($row->draft !== null)<span class="chip bg-warning/15 text-[#7a5410]">Unpublished changes</span>@endif
                        @if ($page === 'home' && ! $row->is_enabled && ! HomeSections::isFixed($row->key))<span class="chip bg-mist text-ink/70">Hidden</span>@endif
                    </summary>

                    <form method="POST" action="{{ route('admin.pages.update', [$page, $row]) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                        @csrf @method('PUT')
                        <input type="hidden" name="section_id" value="{{ $row->id }}">

                        @foreach ($fields as $name => $field)
                            @switch($field[2] ?? 'text')
                                @case('group')
                                    <h4 class="border-t border-mist pt-4 text-sm font-semibold text-ink">{{ $field[0] }}</h4>
                                    @break

                                @case('image')
                                    <x-admin.photo-list :name="$name" :label="$field[0]" :max="1" :website-photos="true"
                                        :photos="PhotoInput::forForm([$current[$name]])"
                                        help="Choose one of the website photos or an upload from the media library, and describe it for people who cannot see it." />
                                    @break

                                @case('video')
                                    @php $mode = $mine ? old("{$name}_mode", 'keep') : 'keep'; @endphp
                                    <fieldset class="space-y-3">
                                        <legend class="field-label">{{ $field[0] }}</legend>
                                        @if ($current[$name] !== '')
                                            <video src="{{ $videoUrl($current[$name]) }}" controls muted preload="metadata" class="aspect-video w-full max-w-md rounded-xl bg-ink"></video>
                                        @else
                                            <p class="rounded-xl bg-cream px-4 py-3 text-sm text-ink/70">No video: the background picture is shown on its own.</p>
                                        @endif
                                        <div class="space-y-2 text-sm" x-data="{ mode: @js($mode) }">
                                            @foreach (['keep' => 'Keep the current video', 'upload' => 'Upload a new video (MP4 or WebM, up to 40 MB)', 'standard' => 'Use the standard video', 'none' => 'No video, picture only'] as $value => $text)
                                                <label class="flex min-h-9 items-center gap-2">
                                                    <input type="radio" name="{{ $name }}_mode" value="{{ $value }}" x-model="mode" class="size-4 accent-ink" @checked($mode === $value)> {{ $text }}
                                                </label>
                                            @endforeach
                                            <div x-show="mode === 'upload'" x-cloak>
                                                <input type="file" name="{{ $name }}_file" accept="video/mp4,video/webm" class="input py-2" aria-label="Video file">
                                                <p class="field-help">Short, silent clips of 10 to 30 seconds work best. The video plays muted and loops.</p>
                                            </div>
                                            @error("{$name}_file")<p class="field-error">{{ $message }}</p>@enderror
                                        </div>
                                    </fieldset>
                                    @break

                                @default
                                    <x-admin.field :name="$name" :label="$field[0]" :type="($field[2] ?? 'text')" rows="4"
                                        :id="$row->key.'-'.$name" :value="is_string($saved[$name] ?? null) ? $saved[$name] : ''" :use-old="$mine"
                                        :placeholder="PageContent::tokens($field[1])" />
                            @endswitch
                        @endforeach

                        <div class="flex flex-wrap gap-2 border-t border-mist pt-4">
                            <button type="submit" class="btn-primary">Save draft</button>
                            @if ($row->draft !== null)
                                <button type="submit" form="discard-{{ $row->id }}" class="btn-light">Discard draft</button>
                            @endif
                            @if (($row->content ?? []) !== [] || ($row->draft ?? []) !== [])
                                <button type="submit" form="reset-{{ $row->id }}" class="btn-ghost">Use the standard content</button>
                            @endif
                        </div>
                    </form>
                    <form id="discard-{{ $row->id }}" method="POST" action="{{ route('admin.pages.discard', [$page, $row]) }}">@csrf</form>
                    <form id="reset-{{ $row->id }}" method="POST" action="{{ route('admin.pages.reset', [$page, $row]) }}">@csrf</form>
                </details>
            @endforeach
        </div>
    </div>
</x-admin.layout>
