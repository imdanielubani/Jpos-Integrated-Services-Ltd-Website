@php
    $phones = array_filter([config('jpos.contact.phone_primary'), config('jpos.contact.phone_secondary')]);
    $emails = array_unique(array_filter([config('jpos.contact.email'), config('jpos.contact.email_bookings')]));
    $tel = fn (string $p) => 'tel:'.preg_replace('/[^\d+]/', '', $p);
    $content = \App\Content\PageContent::for('contact');
    [$head, $aside] = [$content['header'], $content['aside']];
@endphp

<x-layouts.app :seo="$seo" page="Contact">
    <x-sections.form-page :image="\App\Content\Banners::headerImage('contact_header', $head['image']['src'])" :eyebrow="$head['eyebrow']" :title="$head['title']"
        :intro="$head['intro']"
        :breadcrumbs="[['label' => 'Contact us', 'url' => null]]"
        :action="route('contact.store')" :outcome="$outcome" outcome-title="Message" page="Contact" :submit="$head['submit']">

        <fieldset class="grid gap-6 sm:grid-cols-2">
            <legend class="mb-6 font-display text-heading">Your message</legend>
            <x-forms.select name="topic" label="What is it about?" :options="\App\Http\Requests\ContactRequest::TOPICS" :value="$topic" required class="sm:col-span-2" />
            <x-forms.input name="name" label="Full name" required autocomplete="name" class="sm:col-span-2" />
            <x-forms.input name="email" type="email" label="Email" required autocomplete="email" />
            <x-forms.input name="phone" type="tel" label="Phone or WhatsApp" autocomplete="tel" />
            <x-forms.textarea name="message" label="How can we help?" required rows="6" class="sm:col-span-2" />
        </fieldset>

        <x-slot:aside>
            <div class="rounded-md bg-ink p-7 text-cream" data-surface="dark">
                <p class="eyebrow text-brass">{{ $aside['fastest'] }}</p>
                <a href="{{ \App\Support\WhatsApp::link('Contact') }}" target="_blank" rel="noopener" class="mt-4 flex min-h-11 items-center gap-3 font-display text-2xl hover:text-brass">
                    <x-ui.icon name="whatsapp" :size="24" /> {{ $aside['whatsapp'] }}<span class="sr-only"> (opens in a new tab)</span>
                </a>
            </div>
            <dl class="space-y-6 rounded-md bg-white p-7 ring-1 ring-border">
                <div>
                    <dt class="field-label">Phone</dt>
                    @foreach ($phones as $phone)
                        <dd><a href="{{ $tel($phone) }}" class="inline-flex min-h-11 items-center gap-2 font-medium hover:text-brass-dark"><x-ui.icon name="phone" :size="16" /> {{ $phone }}</a></dd>
                    @endforeach
                </div>
                <div>
                    <dt class="field-label">Email</dt>
                    @foreach ($emails as $email)
                        <dd><a href="mailto:{{ $email }}" class="inline-flex min-h-11 items-center gap-2 font-medium break-all hover:text-brass-dark"><x-ui.icon name="mail" :size="16" /> {{ $email }}</a></dd>
                    @endforeach
                </div>
                <div>
                    <dt class="field-label">Location</dt>
                    <dd class="flex items-start gap-2 py-2 font-medium"><x-ui.icon name="map-pin" :size="16" class="mt-1" /> {{ config('jpos.contact.address') ?: config('jpos.contact.city') }}</dd>
                </div>
                @if (config('jpos.contact.hours'))
                    <div><dt class="field-label">Hours</dt><dd class="py-2 font-medium">{{ config('jpos.contact.hours') }}</dd></div>
                @endif
                <div>
                    <dt class="field-label">Follow us</dt>
                    <dd class="flex gap-2">
                        <a href="{{ config('jpos.social.instagram') }}" target="_blank" rel="noopener" class="tap flex items-center justify-center rounded-full ring-1 ring-border hover:bg-cream" aria-label="Instagram (opens in a new tab)"><x-ui.icon name="instagram" :size="18" /></a>
                        <a href="{{ config('jpos.social.threads') }}" target="_blank" rel="noopener" class="tap flex items-center justify-center rounded-full ring-1 ring-border hover:bg-cream" aria-label="Threads (opens in a new tab)"><x-ui.icon name="threads" :size="18" /></a>
                    </dd>
                </div>
            </dl>
        </x-slot:aside>
    </x-sections.form-page>
</x-layouts.app>
