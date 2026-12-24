@php
    use App\Branding\Branding;
    $tz = config('jpos.admin.timezone');
    $colours = collect(Branding::COLOURS)->mapWithKeys(fn ($c, $key) => [$key => old($key, $draft[$key])])->all();
@endphp

<x-admin.layout title="Branding" section="content" heading="Website content" subheading="Colours, fonts and the logo file. The logo itself must not be redrawn; upload only official files.">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>

    @if ($hasDraft)
        <div class="mb-4 flex flex-wrap items-center gap-3 rounded-2xl bg-warning/15 px-4 py-3 text-sm text-[#5c4210]">
            <span class="flex-1">There is an unpublished branding draft.</span>
            <form method="POST" action="{{ route('admin.branding.preview') }}">@csrf<button type="submit" class="btn-light">Preview on the website</button></form>
            <form method="POST" action="{{ route('admin.branding.publish') }}">@csrf<button type="submit" class="btn-primary">Publish</button></form>
            <form method="POST" action="{{ route('admin.branding.discard') }}">@csrf<button type="submit" class="btn-ghost">Discard</button></form>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.branding.update') }}" class="grid gap-4 lg:grid-cols-3" x-data="contrastChecker(@js($colours))" novalidate>
        @csrf @method('PUT')
        <div class="space-y-4 lg:col-span-2">
            <section class="card">
                <h3 class="text-lg">Colours</h3>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach (Branding::COLOURS as $key => [$label, $default])
                        <div>
                            <label for="colour-{{ $key }}" class="field-label">{{ $label }}</label>
                            <div class="flex gap-2">
                                <input type="color" x-model="colours.{{ $key }}" class="h-11 w-14 shrink-0 cursor-pointer rounded-xl border border-mist bg-white p-1" aria-label="Pick {{ strtolower(strtok($label, ':')) }}">
                                <input id="colour-{{ $key }}" name="{{ $key }}" x-model="colours.{{ $key }}" class="input font-mono" maxlength="7" required
                                       @error($key) aria-invalid="true" aria-describedby="colour-{{ $key }}-error" @enderror>
                            </div>
                            <p class="field-help">Standard {{ $default }}</p>
                            @error($key)<p id="colour-{{ $key }}-error" class="field-error">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="card">
                <h3 class="text-lg">Readability</h3>
                <p class="mt-1 text-sm text-ink/65">Each pair must reach 4.5 to 1, the WCAG AA level for normal text. Drafts that fail are not saved.</p>
                <ul class="mt-4 grid gap-2 sm:grid-cols-2">
                    @foreach (Branding::PAIRS as [$fg, $bg, $minimum, $label])
                        <li class="flex items-center gap-3 rounded-xl border border-mist p-3">
                            <span class="grid size-11 shrink-0 place-items-center rounded-lg font-display text-lg" x-bind:style="`color: ${colours.{{ $fg }}}; background: ${colours.{{ $bg }}}`" aria-hidden="true">Aa</span>
                            <span class="min-w-0 flex-1 text-sm">{{ $label }}</span>
                            <span class="text-sm font-medium" x-bind:class="passes('{{ $fg }}', '{{ $bg }}', {{ $minimum }}) ? 'text-success' : 'text-danger'"
                                  x-text="(ratio('{{ $fg }}', '{{ $bg }}') ?? '?') + ':1 ' + (passes('{{ $fg }}', '{{ $bg }}', {{ $minimum }}) ? 'Pass' : 'Too low')"></span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="card space-y-4">
                <h3 class="text-lg">Fonts</h3>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field name="display_font" label="Headings" type="select" :options="collect(Branding::DISPLAY_FONTS)->map(fn ($f) => $f[0])->all()" :value="$draft['display_font']" />
                    <x-admin.field name="body_font" label="Body text" type="select" :options="collect(Branding::BODY_FONTS)->map(fn ($f) => $f[0])->all()" :value="$draft['body_font']" />
                </div>
                <p class="text-xs text-ink/60">Only fonts the website already serves are offered, so pages stay fast and nothing loads from other companies.</p>
            </section>

            <section class="card">
                <x-admin.photo-list :photos="$logo" folder="branding" :max="1" label="Logo file (optional)" />
                <p class="mt-2 text-xs text-ink/60">Leave empty to use the standard drawn logo, which follows the brand colours. An uploaded file is shown as it is.</p>
            </section>
        </div>

        <aside class="space-y-4">
            <section class="card space-y-3 lg:sticky lg:top-4">
                <h3 class="text-lg">Save</h3>
                <p class="text-sm text-ink/65">Saving keeps a draft. Visitors see nothing new until you publish.</p>
                <button type="submit" class="btn-primary w-full">Save draft</button>
                <button type="submit" form="reset-form" class="btn-ghost w-full text-sm">Start from the standard look</button>
            </section>
            <section class="card">
                <h3 class="text-lg">Published versions</h3>
                @if ($revisions->isEmpty())
                    <p class="mt-2 text-sm text-ink/65">The standard look has not been changed yet.</p>
                @else
                    <ul class="mt-3 divide-y divide-mist">
                        @foreach ($revisions as $revision)
                            <li class="flex items-center gap-3 py-2.5">
                                <span class="flex gap-1" aria-hidden="true">
                                    @foreach (array_keys(Branding::COLOURS) as $key)
                                        <span class="size-4 rounded-full ring-1 ring-mist" style="background: {{ preg_match('/^#[0-9a-f]{6}$/i', (string) ($revision->values['branding.'.$key] ?? '')) ? $revision->values['branding.'.$key] : 'transparent' }}"></span>
                                    @endforeach
                                </span>
                                <span class="min-w-0 flex-1 text-xs text-ink/70">{{ $revision->created_at->timezone($tz)->format('j M Y, H:i') }}<span class="block">{{ $revision->user?->name }}</span></span>
                                <button type="submit" form="restore-{{ $revision->id }}" class="btn-ghost px-2 text-xs">Restore</button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </aside>
    </form>
    <form id="reset-form" method="POST" action="{{ route('admin.branding.reset') }}">@csrf</form>
    @foreach ($revisions as $revision)
        <form id="restore-{{ $revision->id }}" method="POST" action="{{ route('admin.branding.restore', $revision) }}">@csrf</form>
    @endforeach
</x-admin.layout>
