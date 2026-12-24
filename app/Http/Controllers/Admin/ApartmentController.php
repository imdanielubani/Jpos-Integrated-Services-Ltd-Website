<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Apartments\SaveApartment;
use App\Audit\Audit;
use App\Content\ContentCache;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApartmentRequest;
use App\Media\PhotoInput;
use App\Models\Apartment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class ApartmentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        return view('admin.apartments.index', [
            'apartments' => Apartment::query()
                ->when($status === 'deleted', fn ($q) => $q->onlyTrashed())
                ->when(array_key_exists((string) $status, Apartment::STATUSES), fn ($q) => $q->where('status', $status))
                ->with('images')->withCount(['images', 'bookingEnquiries', 'bookingEnquiries as open_enquiries_count' => fn ($q) => $q->whereIn('status', ['new', 'contacted', 'awaiting_response'])])
                ->orderBy('sort_order')->orderBy('name')->get(),
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.apartments.form', ['apartment' => new Apartment(['status' => 'draft', 'currency' => 'NGN']), 'photos' => []]);
    }

    public function store(ApartmentRequest $request, SaveApartment $save): RedirectResponse
    {
        $apartment = $save(new Apartment, $request->validated());

        return to_route('admin.apartments.edit', $apartment)->with('success', "{$apartment->name} created.");
    }

    public function edit(Apartment $apartment): View
    {
        return view('admin.apartments.form', [
            'apartment' => $apartment,
            'photos' => PhotoInput::forForm($apartment->images->map->only(['src', 'alt'])->all()),
            'blocked' => $apartment->blockedDates()->where('ends_on', '>=', now()->subDays(1)->toDateString())->get(),
        ]);
    }

    public function update(ApartmentRequest $request, Apartment $apartment, SaveApartment $save): RedirectResponse
    {
        $save($apartment, $request->validated());

        return back()->with('success', 'Changes saved. '.($apartment->isPublished() ? 'They are live on the website.' : 'This apartment is not published.'));
    }

    public function destroy(Request $request, Apartment $apartment): RedirectResponse
    {
        abort_unless($request->user()->can('apartments.delete'), 403);
        Audit::record('deleted', 'apartments', $apartment, "Deleted {$apartment->name}", old: ['name' => $apartment->name, 'status' => $apartment->status]);
        $apartment->delete();

        return to_route('admin.apartments.index')->with('success', "{$apartment->name} deleted. It can be restored from Deleted.");
    }

    public function restore(Request $request, int $id): RedirectResponse
    {
        abort_unless($request->user()->can('apartments.delete'), 403);
        $apartment = Apartment::onlyTrashed()->findOrFail($id);
        if (Apartment::where('slug', $apartment->slug)->exists()) {
            return back()->with('error', 'Another apartment now uses this web address. Change that one first.');
        }
        $apartment->restore();
        $apartment->update(['status' => 'draft']);
        Audit::record('restored', 'apartments', $apartment, "Restored {$apartment->name} as a draft");

        return to_route('admin.apartments.edit', $apartment)->with('success', "{$apartment->name} restored as a draft.");
    }

    public function block(Request $request, Apartment $apartment): RedirectResponse
    {
        $data = $request->validate([
            'starts_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'ends_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:starts_on'],
            'note' => ['nullable', 'string', 'max:200'],
        ]);
        $range = $apartment->blockedDates()->create($data);
        Audit::record('dates_blocked', 'apartments', $apartment, "Blocked {$range->starts_on->format('j M')} to {$range->ends_on->format('j M Y')} for {$apartment->name}", new: $data);

        return back()->with('success', 'Dates blocked. They show as unavailable on the website.');
    }

    public function unblock(Request $request, Apartment $apartment, int $range): RedirectResponse
    {
        $blocked = $apartment->blockedDates()->findOrFail($range);
        Audit::record('dates_freed', 'apartments', $apartment, "Freed {$blocked->starts_on->format('j M')} to {$blocked->ends_on->format('j M Y')} for {$apartment->name}",
            old: ['starts_on' => $blocked->starts_on->format('Y-m-d'), 'ends_on' => $blocked->ends_on->format('Y-m-d')]);
        $blocked->delete();

        return back()->with('success', 'Dates freed.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        abort_unless($request->user()->can('apartments.manage'), 403);
        $ids = $request->validate(['order' => ['required', 'array'], 'order.*' => ['integer', Rule::exists(Apartment::class, 'id')]])['order'];
        foreach (array_values($ids) as $position => $id) {
            Apartment::whereKey($id)->update(['sort_order' => $position + 1]);
        }
        ContentCache::flush('apartments');
        Audit::record('reordered', 'apartments', null, 'Changed the apartment order', new: ['order' => $ids]);

        return back()->with('success', 'Order saved.');
    }
}
