@php
    use App\Content\HomeSections;
    $movable = $rows->reject(fn ($row) => ! empty(HomeSections::SECTIONS[$row->key]['fixed']));
    $drafts = $rows->whereNotNull('draft')->count();
@endphp

<x-admin.layout title="Homepage" section="content" heading="Website content" subheading="Choose which homepage sections are shown, their order and their headings.">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>

    <x-admin.page-head title="Homepage">
        <x-slot:actions>
            <a href="{{ route('admin.pages.preview') }}" target="_blank" rel="noopener" class="btn-light"><x-ui.icon name="eye" :size="16" /> Preview with drafts</a>
            <form method="POST" action="{{ route('admin.pages.publish') }}">@csrf
                <button type="submit" class="btn-primary" @disabled(! $drafts)>Publish {{ $drafts ?: '' }} {{ $drafts ? \Illuminate\Support\Str::plural('draft', $drafts) : 'changes' }}</button>
            </form>
        </x-slot:actions>
    </x-admin.page-head>

    <div class="grid gap-4 lg:grid-cols-3">
        <section class="card lg:col-span-1">
            <h3 class="text-lg">Order and visibility</h3>
            <p class="mt-1 text-sm text-ink/65">The hero always comes first. Changes here apply straight away.</p>
            <div class="mt-4">
                <x-admin.sortable-list :action="route('admin.pages.reorder')" :ids="$movable->pluck('id')">
                    @foreach ($movable as $row)
                        <li class="flex items-center gap-2 rounded-xl border border-mist p-3" x-bind:style="`order: ${items.indexOf({{ $row->id }})}`">
                            <span class="min-w-0 flex-1 text-sm font-medium {{ $row->is_enabled ? '' : 'text-ink/45 line-through' }}">{{ $row->label }}</span>
                            <x-admin.sort-buttons :id="$row->id" :label="$row->label" />
                            <button type="submit" form="toggle-{{ $row->id }}" class="btn-ghost px-2 text-xs">{{ $row->is_enabled ? 'Hide' : 'Show' }}</button>
                        </li>
                    @endforeach
                </x-admin.sortable-list>
                @foreach ($movable as $row)
                    <form id="toggle-{{ $row->id }}" method="POST" action="{{ route('admin.pages.toggle', $row) }}">@csrf</form>
                @endforeach
            </div>
        </section>

        <div class="space-y-3 lg:col-span-2">
            @foreach ($rows as $row)
                @php
                    $saved = $row->draft ?? $row->content ?? [];
                    $mine = old('section_id') == $row->id;
                @endphp
                <details class="card p-4 sm:p-5" @if ($loop->first || ($errors->any() && $mine)) open @endif>
                    <summary class="flex cursor-pointer flex-wrap items-center gap-2 font-medium">
                        {{ $row->label }}
                        @if ($row->draft !== null)<span class="chip bg-warning/15 text-[#7a5410]">Unpublished changes</span>@endif
                        @unless ($row->is_enabled)<span class="chip bg-mist text-ink/70">Hidden</span>@endunless
                    </summary>
                    <form method="POST" action="{{ route('admin.pages.update', $row) }}" class="mt-4 space-y-4">
                        @csrf @method('PUT')
                        <input type="hidden" name="section_id" value="{{ $row->id }}">
                        @foreach (HomeSections::SECTIONS[$row->key]['fields'] as $name => $field)
                            <x-admin.field :name="$name" :label="$field[0]" :type="($field[2] ?? 'text')" rows="4"
                                :id="$row->key.'-'.$name" :value="$saved[$name] ?? ''" :use-old="$mine"
                                :placeholder="$field[1]" help="Leave empty to use the standard wording shown in grey." />
                        @endforeach
                        <div class="flex flex-wrap gap-2">
                            <button type="submit" class="btn-primary">Save draft</button>
                            @if ($row->draft !== null)
                                <button type="submit" form="discard-{{ $row->id }}" class="btn-light">Discard draft</button>
                            @endif
                        </div>
                    </form>
                    <form id="discard-{{ $row->id }}" method="POST" action="{{ route('admin.pages.discard', $row) }}">@csrf</form>
                </details>
            @endforeach
        </div>
    </div>
</x-admin.layout>
