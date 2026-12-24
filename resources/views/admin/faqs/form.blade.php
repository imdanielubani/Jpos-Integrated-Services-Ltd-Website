<x-admin.layout :title="$faq->exists ? 'Edit question' : 'Add question'" section="content" heading="Website content" subheading="Questions and answers on the FAQ page.">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>
    <a href="{{ route('admin.faqs.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> All questions</a>

    <form method="POST" action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" class="card max-w-3xl space-y-4" novalidate>
        @csrf
        @if ($faq->exists) @method('PUT') @endif
        <datalist id="topics">@foreach ($topics as $topic)<option value="{{ $topic }}"></option>@endforeach</datalist>
        <x-admin.field name="topic" label="Topic" :value="$faq->topic" list="topics" required help="Questions are grouped by topic on the page." />
        <x-admin.field name="question" label="Question" :value="$faq->question" required />
        <x-admin.field name="answer" label="Answer" type="textarea" rows="5" :value="$faq->answer" required />
        <x-admin.toggle name="is_published" label="Show on the website" :checked="$faq->is_published" />
        <div class="flex flex-wrap gap-2">
            <button type="submit" class="btn-primary">{{ $faq->exists ? 'Save question' : 'Add question' }}</button>
        </div>
    </form>

    @if ($faq->exists)
        <section class="card mt-4 max-w-3xl" x-data="confirmAction">
            <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}">
                @csrf @method('DELETE')
                <button type="button" class="btn-danger" x-on:click="ask($event)"><x-ui.icon name="trash" :size="16" /> Delete question</button>
            </form>
            <x-admin.confirm title="Delete this question?">It is removed from the FAQ page straight away.</x-admin.confirm>
        </section>
    @endif
</x-admin.layout>
