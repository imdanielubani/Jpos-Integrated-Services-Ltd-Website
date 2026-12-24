<x-admin.layout title="Testimonials" section="content" heading="Website content" subheading="Real reviews only, each published with the person's permission.">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>

    <x-admin.page-head title="Testimonials">
        <x-slot:actions>
            <a href="{{ route('admin.testimonials.create') }}" class="btn-primary"><x-ui.icon name="plus" :size="16" /> Add review</a>
        </x-slot:actions>
    </x-admin.page-head>

    @if ($testimonials->isEmpty())
        <x-admin.empty title="No reviews yet">The reviews section stays hidden on the website until a review is published with permission.</x-admin.empty>
    @else
        <x-admin.sortable-list :action="route('admin.testimonials.reorder')" :ids="$testimonials->pluck('id')">
            @foreach ($testimonials as $testimonial)
                <li class="card flex flex-wrap items-center gap-4 p-4 sm:p-4" x-bind:style="`order: ${items.indexOf({{ $testimonial->id }})}`">
                    <div class="min-w-0 flex-1">
                        <p class="line-clamp-2">{{ $testimonial->quote }}</p>
                        <p class="mt-1 text-sm text-ink/65">{{ $testimonial->name }}@if ($testimonial->context), {{ $testimonial->context }}@endif · {{ $testimonial->source }}</p>
                    </div>
                    @if ($testimonial->is_published && $testimonial->consent_confirmed)
                        <span class="chip bg-success/12 text-success">Published</span>
                    @else
                        <span class="chip bg-mist text-ink/70">Hidden</span>
                    @endif
                    <div class="flex items-center gap-1">
                        <x-admin.sort-buttons :id="$testimonial->id" label="this review" />
                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn-light"><x-ui.icon name="edit" :size="16" /> Edit</a>
                    </div>
                </li>
            @endforeach
        </x-admin.sortable-list>
    @endif
</x-admin.layout>
