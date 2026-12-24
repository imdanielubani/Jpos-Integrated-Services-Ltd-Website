@php
    use App\Support\TextList;
    $editing = $apartment->exists;
    $tz = config('jpos.admin.timezone');
@endphp

<x-admin.layout :title="$editing ? $apartment->name : 'Add apartment'" section="apartments" :heading="$editing ? $apartment->name : 'Add an apartment'"
                :subheading="$editing ? 'Changes go live as soon as you save, while the apartment is published.' : 'Save as a draft first, then publish when the photos and rates are ready.'">
    <x-slot:subnav><x-admin.apartments-nav /></x-slot:subnav>
    <a href="{{ route('admin.apartments.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> All apartments</a>

    <form method="POST" action="{{ $editing ? route('admin.apartments.update', $apartment) : route('admin.apartments.store') }}" class="grid gap-4 lg:grid-cols-3" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="space-y-4 lg:col-span-2">
            <section class="card space-y-4">
                <h3 class="text-lg">The apartment</h3>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field name="name" label="Name" :value="$apartment->name" required class="sm:col-span-2" />
                    <x-admin.field name="slug" label="Web address" :value="$apartment->slug" help="Leave empty to build it from the name. Changing it breaks links people have saved." class="sm:col-span-2" />
                    <x-admin.field name="city_key" label="City" type="select" :options="config('jpos.locations')" :value="$apartment->city_key" required />
                    <x-admin.field name="area" label="Area or district" :value="$apartment->area" placeholder="For example Maitama" />
                </div>
                <x-admin.field name="summary" label="Summary" type="textarea" rows="2" :value="$apartment->summary" required help="One or two sentences for cards and search results." />
                <x-admin.field name="description" label="Description" type="textarea" rows="7" :value="TextList::toParagraphs($apartment->description)" required help="Leave a blank line between paragraphs." />
            </section>

            <section class="card space-y-4">
                <h3 class="text-lg">Rooms and amenities</h3>
                <div class="grid gap-4 sm:grid-cols-3">
                    <x-admin.field name="bedrooms" label="Bedrooms" type="number" min="0" max="20" :value="$apartment->bedrooms" />
                    <x-admin.field name="bathrooms" label="Bathrooms" type="number" min="0" max="20" :value="$apartment->bathrooms" />
                    <x-admin.field name="max_guests" label="Maximum guests" type="number" min="1" :value="$apartment->max_guests" />
                </div>
                <x-admin.field name="key_amenity" label="Highlight" :value="$apartment->key_amenity" placeholder="For example Private cinema room" help="Shown on the apartment card." />
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field name="amenities" label="Amenities" type="textarea" rows="7" :value="TextList::toLines($apartment->amenities)" help="One per line." />
                    <x-admin.field name="house_rules" label="House rules" type="textarea" rows="7" :value="TextList::toLines($apartment->house_rules)" help="One per line." />
                </div>
            </section>

            <section class="card space-y-4">
                <h3 class="text-lg">Rates in naira</h3>
                <p class="text-sm text-ink/65">Leave a rate empty to show Rates on request. The website estimate uses these figures; the team confirms the final price on WhatsApp.</p>
                <div class="grid gap-4 sm:grid-cols-3">
                    <x-admin.field name="nightly_rate" label="Per night" type="number" min="0" step="1000" :value="$apartment->nightly_rate" />
                    <x-admin.field name="weekly_rate" label="Per week" type="number" min="0" step="1000" :value="$apartment->weekly_rate" />
                    <x-admin.field name="monthly_rate" label="Per month" type="number" min="0" step="1000" :value="$apartment->monthly_rate" />
                    <x-admin.field name="cleaning_fee" label="Cleaning fee" type="number" min="0" step="1000" :value="$apartment->cleaning_fee" />
                    <x-admin.field name="caution_deposit" label="Refundable caution deposit" type="number" min="0" step="1000" :value="$apartment->caution_deposit" />
                </div>
            </section>

            <section class="card">
                <x-admin.photo-list :photos="$photos" folder="apartments" />
            </section>

            <section class="card space-y-4">
                <h3 class="text-lg">Map, video and WhatsApp</h3>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field name="latitude" label="Latitude" type="number" step="0.0000001" :value="$apartment->latitude" />
                    <x-admin.field name="longitude" label="Longitude" type="number" step="0.0000001" :value="$apartment->longitude" />
                </div>
                <x-admin.field name="video_url" label="Video tour address" type="url" :value="$apartment->video_url" placeholder="https://" />
                <x-admin.field name="whatsapp_message" label="Booking message for this apartment" type="textarea" rows="2" :value="$apartment->whatsapp_message"
                               help="Optional. Leave empty to use the standard message from WhatsApp settings. Placeholders: {apartment}, {stay}, {guests}, {estimate}, {question}." />
            </section>
        </div>

        <aside class="space-y-4">
            <section class="card space-y-4 lg:sticky lg:top-4">
                <h3 class="text-lg">Visibility</h3>
                <x-admin.field name="status" label="Status" type="select" :options="\App\Models\Apartment::STATUSES" :value="$apartment->status" />
                <x-admin.toggle name="featured" label="Feature on the homepage" :checked="$apartment->featured" />
                <x-admin.toggle name="verified" label="Details checked by the team" :checked="$apartment->verified" help="Shows the verified badge." />
                <x-admin.field name="sort_order" label="Position" type="number" min="0" :value="$apartment->sort_order" help="Lower numbers show first." />
                @can('apartments.manage')
                    <button type="submit" class="btn-primary w-full">{{ $editing ? 'Save changes' : 'Create apartment' }}</button>
                @endcan
                @if ($editing && $apartment->isPublished())
                    <a href="{{ route('apartments.show', $apartment->slug) }}" target="_blank" rel="noopener" class="btn-light w-full"><x-ui.icon name="eye" :size="16" /> View on the website</a>
                @endif
                @if ($editing)
                    <p class="text-xs text-ink/60">Last saved {{ $apartment->updated_at?->timezone($tz)->format('j M Y, H:i') }}</p>
                @endif
            </section>
        </aside>
    </form>

    @if ($editing)
        <div class="mt-4 grid gap-4 lg:grid-cols-3">
            @can('apartments.availability')
                <section class="card lg:col-span-2">
                    <h3 class="text-lg">Booked or unavailable dates</h3>
                    <p class="mt-1 text-sm text-ink/65">Blocked nights show as unavailable on the website, and guests cannot request them on WhatsApp.</p>
                    <form method="POST" action="{{ route('admin.apartments.block', $apartment) }}" class="mt-4 grid items-end gap-3 sm:grid-cols-[1fr_1fr_1.4fr_auto]">
                        @csrf
                        <x-admin.field name="starts_on" label="First night" type="date" :min="now($tz)->format('Y-m-d')" required />
                        <x-admin.field name="ends_on" label="Last night" type="date" :min="now($tz)->format('Y-m-d')" required />
                        <x-admin.field name="note" label="Note" placeholder="For example JB-27B4KQ" />
                        <button type="submit" class="btn-primary">Block</button>
                    </form>
                    @if ($blocked->isEmpty())
                        <p class="mt-5 text-sm text-ink/65">No upcoming blocked dates.</p>
                    @else
                        <ul class="mt-5 divide-y divide-mist">
                            @foreach ($blocked as $range)
                                <li class="flex flex-wrap items-center justify-between gap-2 py-2.5">
                                    <span><span class="font-medium">{{ $range->starts_on->format('D j M') }} to {{ $range->ends_on->format('D j M Y') }}</span>
                                        @if ($range->note)<span class="text-sm text-ink/65"> · {{ $range->note }}</span>@endif</span>
                                    <form method="POST" action="{{ route('admin.apartments.unblock', [$apartment, $range->id]) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-ghost text-danger">Free these dates</button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            @endcan

            @can('apartments.delete')
                <section class="card">
                    <h3 class="text-lg">Delete</h3>
                    <p class="mt-1 text-sm text-ink/65">Removes the apartment from the website. It can be restored later; booking enquiries are kept.</p>
                    <div x-data="confirmAction">
                        <form method="POST" action="{{ route('admin.apartments.destroy', $apartment) }}" class="mt-4">
                            @csrf @method('DELETE')
                            <button type="button" class="btn-danger w-full" x-on:click="ask($event)"><x-ui.icon name="trash" :size="16" /> Delete apartment</button>
                        </form>
                        <x-admin.confirm title="Delete {{ $apartment->name }}?">It disappears from the website straight away. You can restore it from the Deleted list.</x-admin.confirm>
                    </div>
                </section>
            @endcan
        </div>
    @endif
</x-admin.layout>
