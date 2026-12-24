@props([
    'title',
    'eyebrow' => null,
    'intro' => null,
    'breadcrumbs' => [],
    'image' => null,
    'action',                 // form POST url
    'outcome' => null,        // ['reference' => '', 'summary' => [], 'whatsapp' => ''] once saved
    'outcomeTitle' => 'Enquiry',
    'page' => 'Website',
    'submit' => 'Send enquiry',
])

<x-sections.page-header :eyebrow="$eyebrow" :title="$title" :intro="$intro" :image="$image" :breadcrumbs="$breadcrumbs" />

<section id="form" class="scroll-mt-28 bg-cream py-16 lg:py-24">
    <div class="container-site grid gap-12 lg:grid-cols-12 lg:gap-10">
        <div class="lg:col-span-7">
            @if ($outcome)
                <x-forms.outcome :title="$outcomeTitle" :reference="$outcome['reference'] ?? null" :summary="$outcome['summary']" :whatsapp="$outcome['whatsapp']" :page="$page">
                    <p class="mt-8 text-sm text-ink/70"><a href="{{ url()->current() }}" class="link-underline font-semibold text-ink">Start a new {{ \Illuminate\Support\Str::lower($outcomeTitle) }}</a></p>
                </x-forms.outcome>
            @else
                <form method="POST" action="{{ $action }}" class="relative" novalidate>
                    @csrf
                    <x-forms.honeypot />
                    <x-forms.error-summary />
                    {{ $slot }}
                    <x-forms.consent class="mt-10" />
                    <button type="submit" class="btn-ink mt-8 w-full sm:w-auto">{{ $submit }} <x-ui.icon name="arrow-right" :size="18" /></button>
                    <p class="mt-4 text-xs text-ink/70">Fields marked optional can be left blank.</p>
                </form>
            @endif
        </div>

        @isset($aside)
            <aside class="lg:col-span-4 lg:col-start-9">
                <div class="space-y-6 lg:sticky lg:top-28">{{ $aside }}</div>
            </aside>
        @endisset
    </div>
</section>
