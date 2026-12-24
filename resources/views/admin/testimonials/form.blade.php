<x-admin.layout :title="$testimonial->exists ? 'Edit review' : 'Add review'" section="content" heading="Website content" subheading="Copy the review word for word. Do not edit what the person said.">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>
    <a href="{{ route('admin.testimonials.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> All reviews</a>

    <form method="POST" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" class="card max-w-3xl space-y-4" novalidate>
        @csrf
        @if ($testimonial->exists) @method('PUT') @endif
        <x-admin.field name="quote" label="Review" type="textarea" rows="4" :value="$testimonial->quote" required />
        <div class="grid gap-4 sm:grid-cols-2">
            <x-admin.field name="name" label="Name as they agreed to show it" :value="$testimonial->name" required help="A first name and initial is fine." />
            <x-admin.field name="context" label="Context" :value="$testimonial->context" placeholder="Stayed in the Two Bedroom Duplex" />
            <x-admin.field name="source" label="Where the review came from" :value="$testimonial->source" required placeholder="Google review" list="sources" />
        </div>
        <datalist id="sources"><option value="Google review"></option><option value="Airbnb review"></option><option value="Direct message"></option><option value="Email"></option></datalist>
        <div class="space-y-3 rounded-xl bg-cream p-4">
            <x-admin.toggle name="consent_confirmed" label="The person agreed to be quoted on the website" :checked="$testimonial->consent_confirmed" help="Keep their written permission on file." />
            <x-admin.toggle name="is_published" label="Show on the website" :checked="$testimonial->is_published" />
        </div>
        <button type="submit" class="btn-primary">{{ $testimonial->exists ? 'Save review' : 'Add review' }}</button>
    </form>

    @if ($testimonial->exists)
        <section class="card mt-4 max-w-3xl" x-data="confirmAction">
            <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}">
                @csrf @method('DELETE')
                <button type="button" class="btn-danger" x-on:click="ask($event)"><x-ui.icon name="trash" :size="16" /> Delete review</button>
            </form>
            <x-admin.confirm title="Delete this review?">It is removed from the website straight away.</x-admin.confirm>
        </section>
    @endif
</x-admin.layout>
