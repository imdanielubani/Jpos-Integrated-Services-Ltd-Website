<fieldset class="grid gap-6 sm:grid-cols-2">
    <legend class="mb-6 font-display text-heading">{{ $legend ?? 'Your business' }}</legend>
    <x-forms.input name="business_name" :label="$businessLabel ?? 'Business name'" required autocomplete="organization" class="sm:col-span-2" />
    @isset($withType)
        <x-forms.select name="business_type" label="Type of business" :options="\App\Http\Requests\Spirits\TradeFormRequest::BUSINESS_TYPES" required />
    @endisset
    <x-forms.input name="city" label="City or state" required autocomplete="address-level2" />
    <x-forms.input name="contact_name" label="Your name" required autocomplete="name" />
    <x-forms.input name="role" label="Your role" autocomplete="organization-title" />
    <x-forms.input name="email" type="email" label="Work email" required autocomplete="email" />
    <x-forms.input name="phone" type="tel" label="Phone or WhatsApp" required autocomplete="tel" />
</fieldset>
