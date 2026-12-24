<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Content\PropertyRepository;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PropertyRequest;
use App\Media\PhotoInput;
use App\Models\Lead;
use App\Models\Property;
use App\RealEstate\SaveProperty;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class PropertyController extends Controller
{
    public function home(Request $request): RedirectResponse
    {
        return to_route($request->user()->can('properties.view') ? 'admin.properties.list' : 'admin.submissions.index');
    }

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $type = array_key_exists((string) $request->query('type'), PropertyRepository::TYPES) ? $request->query('type') : null;

        return view('admin.properties.index', [
            'properties' => Property::query()->with('images')
                ->when($status === 'deleted', fn ($q) => $q->onlyTrashed())
                ->when(array_key_exists((string) $status, Property::STATUSES), fn ($q) => $q->where('status', $status))
                ->when($type, fn ($q) => $q->where('type', $type))
                ->orderBy('sort_order')->orderByDesc('listed_at')->get(),
            'enquiries' => Lead::where('subject_record_type', (new Property)->getMorphClass())->selectRaw('subject_record_id, count(*) as total')
                ->groupBy('subject_record_id')->pluck('total', 'subject_record_id'),
            'status' => $status,
            'type' => $type,
        ]);
    }

    public function create(): View
    {
        return view('admin.properties.form', ['property' => new Property(['status' => 'draft', 'type' => 'sale']), 'photos' => []]);
    }

    public function store(PropertyRequest $request, SaveProperty $save): RedirectResponse
    {
        $property = $save(new Property, $request->validated());

        return to_route('admin.properties.edit', $property)->with('success', "{$property->title} created.");
    }

    public function edit(Property $property): View
    {
        return view('admin.properties.form', [
            'property' => $property,
            'photos' => PhotoInput::forForm($property->images->map->only(['src', 'alt'])->all()),
        ]);
    }

    public function update(PropertyRequest $request, Property $property, SaveProperty $save): RedirectResponse
    {
        $save($property, $request->validated());

        return back()->with('success', 'Changes saved.');
    }

    public function destroy(Request $request, Property $property): RedirectResponse
    {
        abort_unless($request->user()->can('properties.delete'), 403);
        Audit::record('deleted', 'properties', $property, "Deleted {$property->title}", old: $property->only(['title', 'status']));
        $property->delete();

        return to_route('admin.properties.list')->with('success', "{$property->title} deleted. It can be restored from Deleted.");
    }

    public function restore(Request $request, int $id): RedirectResponse
    {
        abort_unless($request->user()->can('properties.delete'), 403);
        $property = Property::onlyTrashed()->findOrFail($id);
        if (Property::where('slug', $property->slug)->exists()) {
            return back()->with('error', 'Another listing now uses this web address.');
        }
        $property->restore();
        $property->update(['status' => 'draft']);
        Audit::record('restored', 'properties', $property, "Restored {$property->title} as a draft");

        return to_route('admin.properties.edit', $property)->with('success', "{$property->title} restored as a draft.");
    }
}
