<x-admin.layout :title="$template->name" section="emails" heading="Emails" :subheading="\App\Models\EmailTemplate::AUDIENCES[$template->audience].' email'">
    <x-slot:subnav><x-admin.emails-nav /></x-slot:subnav>
    <a href="{{ route('admin.emails.templates') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> All templates</a>

    <div class="grid gap-4 xl:grid-cols-2">
        <form method="POST" action="{{ route('admin.emails.update', $template) }}" class="card space-y-4" novalidate>
            @csrf @method('PUT')
            <h3 class="text-lg">{{ $template->name }}</h3>
            <x-admin.field name="subject" label="Subject" :value="$template->subject" required />
            <x-admin.field name="heading" label="Heading" :value="$template->heading" required />
            <x-admin.field name="intro" label="Opening line" :value="$template->intro" />
            <x-admin.field name="body" label="Message" type="textarea" rows="8" :value="$template->body" required help="Blank line between paragraphs, - for bullet points, **words** for bold." />
            @if ($template->button_url)
                <x-admin.field name="button_label" label="Button text" :value="$template->button_label" help="The button link is set by the website." />
            @endif
            <x-admin.field name="footer" label="Small print" type="textarea" rows="2" :value="$template->footer" />
            @php
                $banners = collect(\App\Console\Commands\EmailBannersCommand::keys())
                    ->mapWithKeys(fn (string $key): array => [$key => \App\Console\Commands\EmailBannersCommand::altText($key)])
                    ->sort()->all();
            @endphp
            <div>
                <x-admin.field name="banner" label="Banner picture" type="select" :options="$banners" :value="$template->banner ?: $template->key"
                               help="Save to see it in the preview. Colours are set in Settings, Email delivery." />
                <img src="{{ asset('images/email/banners/'.($template->banner ?: $template->key).'.jpg') }}" alt="" class="mt-2 w-full rounded-xl border border-mist" loading="lazy">
            </div>
            @if ($template->audience === 'account')
                <p class="text-sm text-ink/65">Invitations are always sent so new team members can sign in.</p>
            @else
                <x-admin.toggle name="is_enabled" label="Send this email" :checked="$template->is_enabled" />
            @endif
            <div class="rounded-xl bg-cream px-4 py-3 text-sm">
                <p class="font-medium">Placeholders for this email</p>
                <p class="mt-1 flex flex-wrap gap-1.5">
                    @foreach ([...$template->variables, 'company', 'company_email', 'company_phone'] as $variable)
                        <code class="rounded bg-white px-1.5 py-0.5 text-xs">{{ '{'.$variable.'}' }}</code>
                    @endforeach
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="submit" class="btn-primary">Save email</button>
                <button type="submit" form="test-form" class="btn-light">Send me a test</button>
                <button type="submit" form="restore-form" class="btn-ghost">Restore standard wording</button>
            </div>
            @if ($editor)<p class="text-xs text-ink/60">Last edited by {{ $editor->name }} on {{ $template->updated_at->timezone(config('jpos.admin.timezone'))->format('j M Y, H:i') }}.</p>@endif
        </form>

        <section class="card p-3 sm:p-3">
            <div class="flex items-center justify-between px-2 pb-2">
                <h3 class="text-lg">Preview with sample details</h3>
                <span class="text-xs text-ink/60">Save to refresh</span>
            </div>
            <iframe src="{{ route('admin.emails.preview', $template) }}" title="Preview of {{ $template->name }}" class="h-[48rem] w-full rounded-xl border border-mist bg-cream" sandbox></iframe>
        </section>
    </div>
    <form id="test-form" method="POST" action="{{ route('admin.emails.test', $template) }}">@csrf</form>
    <form id="restore-form" method="POST" action="{{ route('admin.emails.restore', $template) }}">@csrf</form>
</x-admin.layout>
