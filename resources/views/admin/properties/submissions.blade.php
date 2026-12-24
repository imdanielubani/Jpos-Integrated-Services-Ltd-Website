@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout title="Owner submissions" section="real-estate" heading="Owner submissions" subheading="Properties offered through List your property. Check the details and documents with the owner before listing.">
    <x-slot:subnav><x-admin.real-estate-nav /></x-slot:subnav>

    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.submissions.index') }}" class="subtab-link bg-white" @if (! $status) aria-current="page" @endif>Open</a>
        @foreach (\App\Models\PropertySubmission::STATUSES as $key => $label)
            <a href="{{ route('admin.submissions.index', ['status' => $key]) }}" class="subtab-link bg-white" @if ($status === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </div>

    @if ($submissions->isEmpty())
        <x-admin.empty title="No submissions">Owners can offer a property from the List your property page.</x-admin.empty>
    @else
        <div class="card overflow-x-auto p-3 sm:p-3">
            <table class="data-table min-w-[44rem]">
                <thead><tr><th scope="col">Reference</th><th scope="col">Property</th><th scope="col">Owner</th><th scope="col">Status</th><th scope="col">Received</th></tr></thead>
                <tbody>
                    @foreach ($submissions as $submission)
                        <tr>
                            <td><a href="{{ route('admin.submissions.show', $submission) }}" class="font-mono text-xs font-semibold hover:underline">{{ $submission->reference }}</a></td>
                            <td>{{ \App\Content\PropertyRepository::TYPES[$submission->listing_type] ?? $submission->listing_type }}<span class="block text-xs text-ink/60">{{ $submission->location }}</span></td>
                            <td>{{ $submission->owner_name }}<span class="block text-xs text-ink/60">{{ \App\Http\Requests\RealEstate\ListPropertyRequest::RELATIONSHIPS[$submission->relationship] ?? '' }}</span></td>
                            <td><x-admin.status :status="$submission->status" :label="\App\Models\PropertySubmission::STATUSES[$submission->status]" /></td>
                            <td class="whitespace-nowrap text-ink/70">{{ $submission->created_at->timezone($tz)->format('j M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-admin.pagination :paginator="$submissions" />
    @endif
</x-admin.layout>
