<x-admin.layout title="Email templates" section="emails" heading="Emails" subheading="The wording of every email the website sends. Placeholders in braces are filled in when each email goes out.">
    <x-slot:subnav><x-admin.emails-nav /></x-slot:subnav>

    <div class="grid gap-4 lg:grid-cols-3">
        @foreach (\App\Models\EmailTemplate::AUDIENCES as $audience => $label)
            <section class="card">
                <h3 class="text-lg">{{ $label }}</h3>
                <ul class="mt-3 divide-y divide-mist">
                    @foreach ($groups[$audience] ?? [] as $template)
                        <li class="flex items-center gap-3 py-2.5">
                            <a href="{{ route('admin.emails.edit', $template) }}" class="min-w-0 flex-1 text-sm font-medium hover:underline">{{ $template->name }}</a>
                            @unless ($template->is_enabled)<span class="chip bg-mist text-ink/70">Off</span>@endunless
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
</x-admin.layout>
