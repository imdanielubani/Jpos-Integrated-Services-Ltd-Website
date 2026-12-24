@if ($errors->any())
    <div class="mb-8 rounded-sm border-l-2 border-red-700 bg-white px-5 py-4 text-sm" role="alert" tabindex="-1" x-data x-init="$el.focus()">
        <p class="font-semibold text-ink">Please check the highlighted {{ $errors->count() === 1 ? 'field' : 'fields' }}.</p>
        <ul class="mt-1 list-disc pl-5 text-ink/80">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
