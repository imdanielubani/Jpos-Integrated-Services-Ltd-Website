{{-- A card list whose order changes with up and down buttons, saved by one form. --}}
@props(['action', 'ids', 'can' => true])

<form method="POST" action="{{ $action }}" {{ $attributes->only('id') }} x-data="sortableList(@js(collect($ids)->values()))">
    @csrf
    <ul class="grid gap-3">{{ $slot }}</ul>
    <template x-for="id in items" :key="id"><input type="hidden" name="order[]" :value="id"></template>
    @if ($can && count($ids) > 1)
        <div class="mt-4 flex justify-end"><button type="submit" class="btn-light">Save order</button></div>
    @endif
</form>
