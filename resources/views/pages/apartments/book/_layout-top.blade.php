{{-- Shared page header for the booking steps. Expects $apartment, $step, $heading, $back and $backLabel. --}}
<x-sections.page-header :eyebrow="'Booking · '.$apartment->name" :title="$heading" :image="$apartment->photos[0]['src'] ?? null"
    :breadcrumbs="[
        ['label' => 'Apartments', 'url' => route('apartments.index')],
        ['label' => $apartment->name, 'url' => $back],
        ['label' => $heading, 'url' => null],
    ]">
    <x-ui.steps tone="dark" class="mt-10 lg:mt-14" :steps="\App\Http\Controllers\ApartmentBookingController::STEPS" :current="$step" />
</x-sections.page-header>
