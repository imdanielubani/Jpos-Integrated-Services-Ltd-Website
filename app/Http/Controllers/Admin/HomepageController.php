<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Admin\Reorder;
use App\Audit\Audit;
use App\Content\ApartmentRepository;
use App\Content\BrandRepository;
use App\Content\HomeSections;
use App\Content\PropertyRepository;
use App\Content\TestimonialRepository;
use App\Http\Controllers\Controller;
use App\Models\PageSection;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Homepage sections: shown or hidden and reordered straight away; heading
 * and introduction changes are drafts until published.
 */
final class HomepageController extends Controller
{
    public function __construct(private readonly HomeSections $sections) {}

    public function index(): View
    {
        $this->sections->sync();

        return view('admin.pages.home', [
            'rows' => PageSection::where('page', 'home')->get()
                ->sortBy(fn (PageSection $s): int => empty(HomeSections::SECTIONS[$s->key]['fixed']) ? $s->sort_order : -1)
                ->filter(fn (PageSection $s): bool => isset(HomeSections::SECTIONS[$s->key]))->values(),
        ]);
    }

    public function update(Request $request, PageSection $section): RedirectResponse
    {
        $fields = $this->fields($section);
        $data = $request->validate(collect($fields)->mapWithKeys(fn (array $field, string $name): array => [
            $name => ['nullable', 'string', ($field[2] ?? 'text') === 'textarea' ? 'max:1200' : 'max:200'],
        ])->all());
        $draft = collect($data)->map(fn ($v): string => trim((string) $v))->all();

        $section->update(['draft' => $draft === ($section->content ?? []) ? null : $draft]);
        Audit::record('draft_saved', 'content', $section, "Saved a draft of the homepage {$section->label} section", old: $section->content, new: $draft);

        return back()->with('success', 'Draft saved. Preview it, then publish.');
    }

    public function toggle(PageSection $section): RedirectResponse
    {
        $this->fields($section);
        abort_if(! empty(HomeSections::SECTIONS[$section->key]['fixed']), 422, 'The hero is always shown.');
        $section->is_enabled = ! $section->is_enabled;
        Audit::save('content', $section, ($section->is_enabled ? 'Showed' : 'Hid')." the homepage {$section->label} section");

        return back()->with('success', $section->is_enabled ? "{$section->label} is shown on the homepage." : "{$section->label} is hidden from the homepage.");
    }

    public function reorder(Request $request): RedirectResponse
    {
        Reorder::apply($request, PageSection::class, 'content', 'Changed the order of the homepage sections');

        return back()->with('success', 'Order saved. The homepage shows it now.');
    }

    public function publish(): RedirectResponse
    {
        $count = 0;
        PageSection::where('page', 'home')->whereNotNull('draft')->get()->each(function (PageSection $section) use (&$count): void {
            $old = $section->content;
            $section->update(['content' => $section->draft, 'draft' => null]);
            Audit::record('published', 'content', $section, "Published the homepage {$section->label} section", old: $old, new: $section->content);
            $count++;
        });

        return back()->with('success', $count ? 'Published. The homepage shows the new text now.' : 'There were no drafts to publish.');
    }

    public function discard(PageSection $section): RedirectResponse
    {
        $this->fields($section);
        $section->update(['draft' => null]);

        return back()->with('success', 'Draft discarded.');
    }

    public function preview(ApartmentRepository $apartments, BrandRepository $brands, PropertyRepository $properties, TestimonialRepository $testimonials): View
    {
        return view('pages.home.index', [
            'seo' => new Seo(title: 'Preview: homepage', description: 'Homepage preview', index: false),
            'featuredApartments' => $apartments->featured(),
            'brands' => $brands->all(),
            'featuredProperties' => $properties->featured(),
            'testimonials' => $testimonials->all(),
            'sections' => $this->sections->withDrafts(),
            'previewing' => true,
        ]);
    }

    /** @return array<string, array{0: string, 1: string, 2?: string}> */
    private function fields(PageSection $section): array
    {
        abort_unless($section->page === 'home' && isset(HomeSections::SECTIONS[$section->key]), 404);

        return HomeSections::SECTIONS[$section->key]['fields'];
    }
}
