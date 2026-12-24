<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Admin\Reorder;
use App\Audit\Audit;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Real reviews only. A review cannot be published until someone confirms
 * the person agreed to have their words shown on the website.
 */
final class TestimonialController extends Controller
{
    public function index(): View
    {
        return view('admin.testimonials.index', ['testimonials' => Testimonial::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create(): View
    {
        return view('admin.testimonials.form', ['testimonial' => new Testimonial]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save(new Testimonial(['sort_order' => (int) Testimonial::max('sort_order') + 1]), $request);

        return to_route('admin.testimonials.index')->with('success', 'Review added.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', ['testimonial' => $testimonial]);
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $this->save($testimonial, $request);

        return to_route('admin.testimonials.index')->with('success', 'Review saved.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        Audit::record('deleted', 'testimonials', $testimonial, "Deleted the review from {$testimonial->name}", old: $testimonial->only(['quote', 'name', 'source']));
        $testimonial->delete();

        return to_route('admin.testimonials.index')->with('success', 'Review deleted.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        Reorder::apply($request, Testimonial::class, 'testimonials', 'Changed the order of the reviews');

        return back()->with('success', 'Order saved.');
    }

    private function save(Testimonial $testimonial, Request $request): void
    {
        $request->merge(['is_published' => $request->boolean('is_published'), 'consent_confirmed' => $request->boolean('consent_confirmed')]);
        $data = $request->validate([
            'quote' => ['required', 'string', 'max:1200'],
            'name' => ['required', 'string', 'max:120'],
            'context' => ['nullable', 'string', 'max:160'],
            'source' => ['required', 'string', 'max:120'],
            'consent_confirmed' => ['boolean'],
            'is_published' => ['boolean', 'declined_if:consent_confirmed,false'],
        ], ['is_published.declined_if' => 'Confirm the person agreed to be quoted before publishing their review.']);

        $testimonial->fill($data);
        Audit::save('testimonials', $testimonial, ($testimonial->exists ? 'Updated' : 'Added')." the review from {$testimonial->name}");
    }
}
