@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout :title="$submission->reference" section="real-estate" :heading="$submission->location" :subheading="'Owner submission '.$submission->reference">
    <x-slot:subnav><x-admin.real-estate-nav /></x-slot:subnav>
    <a href="{{ route('admin.submissions.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> Owner submissions</a>

    <div class="grid gap-4 lg:grid-cols-3">
        <section class="card lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <h3 class="text-lg">{{ \App\Content\PropertyRepository::TYPES[$submission->listing_type] ?? $submission->listing_type }}</h3>
                <x-admin.status :status="$submission->status" :label="\App\Models\PropertySubmission::STATUSES[$submission->status]" />
            </div>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-xs text-ink/60">Owner</dt><dd>{{ $submission->owner_name }}</dd></div>
                <div><dt class="text-xs text-ink/60">Relationship</dt><dd>{{ \App\Http\Requests\RealEstate\ListPropertyRequest::RELATIONSHIPS[$submission->relationship] ?? $submission->relationship }}</dd></div>
                <div><dt class="text-xs text-ink/60">Email</dt><dd><a href="mailto:{{ $submission->email }}" class="break-all underline">{{ $submission->email }}</a></dd></div>
                <div><dt class="text-xs text-ink/60">Phone</dt><dd><a href="tel:{{ preg_replace('/[^\d+]/', '', $submission->phone) }}" class="underline">{{ $submission->phone }}</a></dd></div>
                <div><dt class="text-xs text-ink/60">Location</dt><dd>{{ $submission->location }}</dd></div>
                <div><dt class="text-xs text-ink/60">Bedrooms</dt><dd>{{ $submission->bedrooms ?? 'Not given' }}</dd></div>
                <div><dt class="text-xs text-ink/60">Asking price</dt><dd>{{ $submission->details['price'] ?? 'Not given' }}</dd></div>
                <div><dt class="text-xs text-ink/60">Title document</dt><dd>{{ $submission->details['title_document'] ?? 'Not given' }}</dd></div>
            </dl>
            <p class="mt-5 rounded-xl bg-cream px-4 py-3 whitespace-pre-line">{{ $submission->description }}</p>
            <p class="mt-3 text-xs text-ink/60">Received {{ $submission->created_at->timezone($tz)->format('j F Y, H:i') }}</p>
        </section>

        <div class="space-y-4">
            @if ($submission->status === 'converted' && $submission->property)
                <section class="card">
                    <h3 class="text-lg">Listing</h3>
                    <p class="mt-2 text-sm text-ink/70">Turned into a listing by {{ $submission->decider?->name ?? 'a former administrator' }}.</p>
                    <a href="{{ route('admin.properties.edit', $submission->property) }}" class="btn-primary mt-4 w-full">Open the listing</a>
                </section>
            @else
                <section class="card">
                    <h3 class="text-lg">Review</h3>
                    <form method="POST" action="{{ route('admin.submissions.decide', $submission) }}" class="mt-4 space-y-4">
                        @csrf
                        <x-admin.field name="status" label="Decision" type="select" :options="collect(\App\Models\PropertySubmission::STATUSES)->except('converted')->all()" :value="$submission->status" />
                        <x-admin.field name="decision_note" label="Note" type="textarea" rows="3" :value="$submission->decision_note" help="Needed when asking for more information or rejecting." />
                        <button type="submit" class="btn-light w-full">Save review</button>
                    </form>
                    @if ($submission->decided_at)
                        <p class="mt-3 text-xs text-ink/60">Last reviewed by {{ $submission->decider?->name }} on {{ $submission->decided_at->timezone($tz)->format('j M Y, H:i') }}</p>
                    @endif
                </section>
                @can('properties.manage')
                    <section class="card">
                        <h3 class="text-lg">Turn into a listing</h3>
                        <p class="mt-1 text-sm text-ink/65">Creates a draft listing from these details. Nothing is published until you finish it.</p>
                        <form method="POST" action="{{ route('admin.submissions.convert', $submission) }}" class="mt-4">
                            @csrf
                            <button type="submit" class="btn-primary w-full">Create draft listing</button>
                        </form>
                    </section>
                @endcan
            @endif
        </div>
    </div>
</x-admin.layout>
