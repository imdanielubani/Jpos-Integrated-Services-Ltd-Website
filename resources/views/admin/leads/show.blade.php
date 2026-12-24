@php
    $tz = config('jpos.admin.timezone');
    $labels = [
        'topic' => 'Topic', 'business_type' => 'Business type', 'role' => 'Role', 'volume' => 'Volume', 'frequency' => 'Order frequency',
        'city' => 'City', 'registration' => 'Registration', 'years' => 'Years trading', 'regions' => 'Regions', 'current_brands' => 'Current brands',
        'storage' => 'Storage', 'monthly_volume' => 'Monthly volume', 'interest' => 'Interest', 'property' => 'Property', 'relationship' => 'Relationship',
        'type' => 'Listing type', 'area' => 'Area', 'bedrooms' => 'Bedrooms', 'price' => 'Price given', 'title_document' => 'Title document',
    ];
    $record = $lead->subjectRecord;
    $recordLink = match (true) {
        $record instanceof \App\Models\TradeAccount && Route::has('admin.trade.show') => [route('admin.trade.show', $record), 'Open the trade account review'],
        $record instanceof \App\Models\QuoteRequest && Route::has('admin.quotes.show') => [route('admin.quotes.show', $record), 'Open the quote request'],
        $record instanceof \App\Models\PropertySubmission && Route::has('admin.submissions.show') => [route('admin.submissions.show', $record), 'Open the property submission'],
        $record instanceof \App\Models\Property && Route::has('admin.properties.edit') => [route('admin.properties.edit', $record), 'Open the listing'],
        default => null,
    };
@endphp

<x-admin.layout :title="$lead->reference" section="leads" :heading="$lead->name" :subheading="$lead->categoryLabel().' · '.$lead->divisionLabel().' · '.$lead->reference">
    <a href="{{ route('admin.leads.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> Back to the inbox</a>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            <section class="card">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="text-lg">{{ $lead->subject ?: $lead->categoryLabel() }}</h3>
                        <p class="text-sm text-ink/65">Received {{ $lead->created_at->timezone($tz)->format('l j F Y, H:i') }}@if ($lead->source_page) from <a href="{{ $lead->source_page }}" target="_blank" rel="noopener" class="underline">{{ parse_url($lead->source_page, PHP_URL_PATH) }}</a>@endif</p>
                    </div>
                    <x-admin.status :status="$lead->status" :label="\App\Models\Lead::STATUSES[$lead->status]" />
                </div>

                @if ($lead->message)
                    <div class="mt-5 rounded-xl bg-cream px-4 py-3.5 whitespace-pre-line">{{ $lead->message }}</div>
                @endif

                <dl class="mt-5 grid gap-x-6 gap-y-3 sm:grid-cols-2">
                    @foreach ($lead->details ?? [] as $key => $value)
                        <div>
                            <dt class="text-xs text-ink/60">{{ $labels[$key] ?? \Illuminate\Support\Str::headline($key) }}</dt>
                            <dd>{{ is_array($value) ? implode(', ', $value) : $value }}</dd>
                        </div>
                    @endforeach
                </dl>

                @if ($recordLink)
                    <a href="{{ $recordLink[0] }}" class="btn-light mt-5">{{ $recordLink[1] }} <x-ui.icon name="arrow-right" :size="16" /></a>
                @endif
            </section>

            @can('leads.manage')
                <section id="reply" class="card scroll-mt-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-lg">Reply by email</h3>
                        @if ($lead->email)
                            <span class="text-sm text-ink/65">To {{ $lead->email }}</span>
                        @endif
                    </div>
                    @if ($lead->email)
                        <form method="POST" action="{{ route('admin.leads.reply', $lead) }}" class="mt-4 space-y-4">
                            @csrf
                            <x-admin.field name="reply_subject" label="Subject" required maxlength="200"
                                :value="'Re: '.($lead->subject ?: $lead->categoryLabel()).' ('.$lead->reference.')'" />
                            <x-admin.field name="reply" label="Message" type="textarea" rows="7" required maxlength="5000"
                                :placeholder="'Write your reply to '.\Illuminate\Support\Str::before($lead->name, ' ').'. The greeting and the company sign off are added for you.'" />
                            <p class="text-sm text-ink/65">Sent from {{ config('mail.from.address') }} in the {{ config('jpos.short_name') }} email design. When the customer replies, it goes to {{ config('jpos.mail.reply_to') ?: config('jpos.contact.email') }}. The email is saved in the history below.</p>
                            <button type="submit" class="btn-primary"><x-ui.icon name="mail" :size="16" /> Send reply</button>
                        </form>
                    @else
                        <p class="mt-3 text-sm text-ink/65">This enquiry has no email address. Use the phone number or WhatsApp, then record the conversation as a note.</p>
                    @endif
                </section>
            @endcan

            <section class="card">
                <h3 class="text-lg">Notes and history</h3>
                @can('leads.manage')
                    <form method="POST" action="{{ route('admin.leads.notes.store', $lead) }}" class="mt-4 grid gap-3 sm:grid-cols-[12rem_minmax(0,1fr)]">
                        @csrf
                        <x-admin.field name="kind" label="Type" type="select" :options="\App\Models\LeadNote::KINDS" value="note" />
                        <x-admin.field name="body" label="Note" type="textarea" rows="2" placeholder="What happened, what was agreed, what comes next" required />
                        <div class="sm:col-start-2"><button type="submit" class="btn-primary">Add note</button></div>
                    </form>
                @endcan

                @if ($lead->notes->isEmpty())
                    <p class="mt-5 text-sm text-ink/65">No notes yet.</p>
                @else
                    <ol class="mt-6 space-y-4 border-l border-mist pl-5">
                        @foreach ($lead->notes as $note)
                            <li class="relative">
                                <span class="absolute top-1.5 -left-[1.6rem] size-2.5 rounded-full {{ match ($note->kind) { 'status' => 'bg-brass', 'email' => 'bg-success', default => 'bg-ink/40' } }}" aria-hidden="true"></span>
                                <p class="text-xs text-ink/60">{{ \App\Models\LeadNote::KINDS[$note->kind] ?? $note->kind }} · {{ $note->author?->name ?? 'Former administrator' }} · {{ $note->created_at->timezone($tz)->format('j M Y, H:i') }}</p>
                                <p class="mt-1 whitespace-pre-line">{{ $note->body }}</p>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>
        </div>

        <aside class="space-y-4">
            <section class="card">
                <h3 class="text-lg">Contact</h3>
                <ul class="mt-3 space-y-2.5 text-sm">
                    @if ($lead->company)<li class="flex gap-2"><x-ui.icon name="briefcase" :size="16" class="mt-0.5 text-ink/55" /> {{ $lead->company }}</li>@endif
                    @if ($lead->email)<li class="flex gap-2"><x-ui.icon name="mail" :size="16" class="mt-0.5 text-ink/55" /> <a href="mailto:{{ $lead->email }}?subject={{ rawurlencode('Re: '.$lead->reference) }}" class="break-all underline">{{ $lead->email }}</a></li>@endif
                    @if ($lead->phone)
                        <li class="flex gap-2"><x-ui.icon name="phone" :size="16" class="mt-0.5 text-ink/55" /> <a href="tel:{{ preg_replace('/[^\d+]/', '', $lead->phone) }}" class="underline">{{ $lead->phone }}</a></li>
                    @endif
                </ul>
                @if ($lead->phone)
                    @php $wa = preg_replace('/\D+/', '', $lead->phone); $wa = str_starts_with($wa, '0') ? '234'.substr($wa, 1) : $wa; @endphp
                    <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="btn-light mt-4 w-full"><x-ui.icon name="whatsapp" :size="16" /> Open WhatsApp chat</a>
                @endif
            </section>

            @can('leads.manage')
                <section class="card">
                    <h3 class="text-lg">Progress</h3>
                    <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="mt-4 space-y-4">
                        @csrf @method('PUT')
                        <x-admin.field name="status" label="Status" type="select" :options="\App\Models\Lead::STATUSES" :value="$lead->status" />
                        <x-admin.field name="assigned_to" label="Assigned to" type="select" :options="['' => 'Nobody'] + $team" :value="$lead->assigned_to" />
                        <x-admin.field name="note" label="Note for the history" type="textarea" rows="2" help="Optional. Saved with the change." />
                        <button type="submit" class="btn-primary w-full">Save</button>
                    </form>
                    @if ($lead->assigned_to !== auth()->id())
                        <form method="POST" action="{{ route('admin.leads.assign-me', $lead) }}" class="mt-2">@csrf
                            <button type="submit" class="btn-light w-full">Assign to me</button>
                        </form>
                    @endif
                </section>
            @endcan

            @if ($history->isNotEmpty())
                <section class="card">
                    <h3 class="text-lg">Audit trail</h3>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($history as $entry)
                            <li class="text-ink/75"><span class="text-ink">{{ $entry->user_name ?? 'System' }}</span> {{ lcfirst($entry->description ?? $entry->action) }} <span class="block text-xs text-ink/55">{{ $entry->created_at->timezone($tz)->format('j M Y, H:i') }}</span></li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </aside>
    </div>
</x-admin.layout>
