<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Content\PropertyRepository;
use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertySubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Properties owners have offered through the website. A submission can be
 * approved, rejected, sent back for more information, or turned into a
 * draft listing that the team completes before publishing.
 */
final class PropertySubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $status = array_key_exists((string) $request->query('status'), PropertySubmission::STATUSES) ? $request->query('status') : null;

        return view('admin.properties.submissions', [
            'submissions' => PropertySubmission::query()
                ->when($status, fn ($q) => $q->where('status', $status), fn ($q) => $q->whereIn('status', ['new', 'info_requested', 'approved']))
                ->latest()->paginate(25)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(PropertySubmission $submission): View
    {
        return view('admin.properties.submission', ['submission' => $submission->load('decider:id,name', 'property', 'lead')]);
    }

    public function decide(Request $request, PropertySubmission $submission): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['new', 'info_requested', 'approved', 'rejected'])],
            'decision_note' => ['required_if:status,rejected,info_requested', 'nullable', 'string', 'max:2000'],
        ], ['decision_note.required_if' => 'Add a note explaining what is needed or why.']);

        if ($submission->status === 'converted') {
            return back()->with('error', 'This submission is already a listing.');
        }

        $submission->fill([...$data, 'decided_by' => $request->user()->id, 'decided_at' => now()]);
        Audit::save('properties', $submission, "Marked submission {$submission->reference} as ".PropertySubmission::STATUSES[$data['status']]);
        $submission->lead?->update(['status' => match ($data['status']) {
            'rejected' => 'rejected', 'new' => 'new', default => 'in_progress',
        }]);

        return back()->with('success', 'Submission updated.');
    }

    public function convert(Request $request, PropertySubmission $submission): RedirectResponse
    {
        abort_unless($request->user()->can('properties.manage'), 403);
        if ($submission->property_id) {
            return to_route('admin.properties.edit', $submission->property_id);
        }

        $property = DB::transaction(function () use ($submission, $request): Property {
            $city = $submission->details['city'] ?? '';
            $cityKey = collect(config('jpos.locations'))->search(fn (string $name): bool => Str::lower($name) === Str::lower(trim($city))) ?: array_key_first(config('jpos.locations'));
            $type = array_key_exists($submission->listing_type, PropertyRepository::TYPES) ? $submission->listing_type : 'sale';
            $title = PropertyRepository::TYPES[$type].' in '.($submission->details['area'] ?? $submission->location);

            $property = Property::create([
                'slug' => Str::slug($title.' '.Str::lower(Str::after($submission->reference, '-'))),
                'title' => $title,
                'type' => $type,
                'status' => 'draft',
                'city_key' => $cityKey,
                'city' => config("jpos.locations.{$cityKey}"),
                'area' => $submission->details['area'] ?? null,
                'summary' => Str::limit((string) $submission->description, 300),
                'description' => array_values(array_filter([trim((string) $submission->description)])),
                'price' => $submission->asking_price,
                'bedrooms' => $submission->bedrooms,
                'features' => [],
                'title_document' => $submission->details['title_document'] ?? null,
            ]);

            $submission->fill(['status' => 'converted', 'property_id' => $property->id, 'decided_by' => $request->user()->id, 'decided_at' => now()]);
            Audit::save('properties', $submission, "Converted submission {$submission->reference} into a draft listing");
            Audit::record('created', 'properties', $property, "Created draft listing {$property->title} from {$submission->reference}");
            $submission->lead?->update(['status' => 'converted', 'closed_at' => now()]);

            return $property;
        });

        return to_route('admin.properties.edit', $property)->with('success', 'Draft listing created. Check every detail, add photos and the price, then publish.');
    }
}
