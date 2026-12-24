<x-admin.layout title="FAQs" section="content" heading="Website content" subheading="Questions and answers on the FAQ page. Answers must match how the business really works.">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>

    <x-admin.page-head title="FAQs">
        <x-slot:actions>
            <a href="{{ route('faq') }}" target="_blank" rel="noopener" class="btn-light"><x-ui.icon name="eye" :size="16" /> View page</a>
            <a href="{{ route('admin.faqs.create') }}" class="btn-primary"><x-ui.icon name="plus" :size="16" /> Add question</a>
        </x-slot:actions>
    </x-admin.page-head>

    @if ($faqs->isEmpty())
        <x-admin.empty title="No questions yet">The FAQ page shows a short message until a question is published.</x-admin.empty>
    @else
        <x-admin.sortable-list :action="route('admin.faqs.reorder')" :ids="$faqs->pluck('id')">
            @foreach ($faqs as $faq)
                <li class="card flex flex-wrap items-center gap-4 p-4 sm:p-4" x-bind:style="`order: ${items.indexOf({{ $faq->id }})}`">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-medium text-ink/60">{{ $faq->topic }}</p>
                        <p class="font-medium">{{ $faq->question }}</p>
                        <p class="mt-1 line-clamp-2 text-sm text-ink/65">{{ $faq->answer }}</p>
                    </div>
                    @unless ($faq->is_published)<span class="chip bg-mist text-ink/70">Hidden</span>@endunless
                    <div class="flex items-center gap-1">
                        <x-admin.sort-buttons :id="$faq->id" label="this question" />
                        <a href="{{ route('admin.faqs.edit', $faq) }}" class="btn-light"><x-ui.icon name="edit" :size="16" /> Edit</a>
                    </div>
                </li>
            @endforeach
        </x-admin.sortable-list>
    @endif
</x-admin.layout>
