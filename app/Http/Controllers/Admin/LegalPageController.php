<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Content\ContentCache;
use App\Content\LegalPages;
use App\Content\LegalText;
use App\Http\Controllers\Controller;
use App\Models\PageSection;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Privacy policy and terms. Edits are kept as a draft until someone
 * publishes them, so a half finished change never reaches visitors.
 */
final class LegalPageController extends Controller
{
    public function index(): RedirectResponse
    {
        return to_route('admin.legal.edit', array_key_first(LegalPages::PAGES));
    }

    public function edit(string $page): View
    {
        $this->known($page);

        return view('admin.legal.edit', [
            'page' => $page,
            'meta' => LegalPages::PAGES[$page],
            'sections' => PageSection::where('page', $page)->orderBy('sort_order')->get(),
            'placeholders' => LegalText::placeholders(),
        ]);
    }

    public function store(Request $request, string $page): RedirectResponse
    {
        $this->known($page);
        $data = $this->validated($request);
        $key = Str::slug($data['heading']) ?: 'section';
        while (PageSection::where('page', $page)->where('key', $key)->exists()) {
            $key .= '-'.Str::lower(Str::random(3));
        }

        $section = PageSection::create([
            'page' => $page, 'key' => $key, 'label' => $data['heading'], 'is_enabled' => false,
            'sort_order' => (int) PageSection::where('page', $page)->max('sort_order') + 1,
            'content' => ['heading' => $data['heading'], 'body' => $data['body']],
            'draft' => ['heading' => $data['heading'], 'body' => $data['body']],
        ]);
        Audit::record('created', 'legal', $section, "Added the section {$data['heading']} to {$page} as a draft", new: $data);

        return back()->with('success', 'Section added as a draft. Publish to show it.');
    }

    public function update(Request $request, string $page, PageSection $section): RedirectResponse
    {
        $this->owned($page, $section);
        $data = $this->validated($request);
        $section->update(['draft' => [...$section->content, 'heading' => $data['heading'], 'body' => $data['body']]]);
        Audit::record('draft_saved', 'legal', $section, "Saved a draft of {$data['heading']} in {$page}", old: $section->only('content'), new: $data);

        return back()->with('success', 'Draft saved. Visitors still see the published text.');
    }

    public function destroy(string $page, PageSection $section): RedirectResponse
    {
        $this->owned($page, $section);
        Audit::record('deleted', 'legal', $section, "Removed the section {$section->label} from {$page}", old: $section->only(['key', 'content']));
        $section->delete();

        return back()->with('success', 'Section removed.');
    }

    public function discard(string $page, PageSection $section): RedirectResponse
    {
        $this->owned($page, $section);
        $section->update(['draft' => null]);

        return back()->with('success', 'Draft discarded.');
    }

    public function preview(LegalPages $legal, string $page): View
    {
        $this->known($page);
        $meta = LegalPages::PAGES[$page];

        return view('pages.legal._layout', [
            'seo' => new Seo(title: 'Preview: '.$meta['title'], description: $meta['intro'], index: false),
            'title' => $meta['title'],
            'intro' => $meta['intro'],
            'updated' => now()->format('Y-m-d'),
            'previewing' => true,
            'sections' => PageSection::where('page', $page)->orderBy('sort_order')->get()
                ->filter(fn (PageSection $s): bool => $s->is_enabled || $s->draft !== null)
                ->map(fn (PageSection $s): array => ['key' => $s->key, ...($s->draft ?? $s->content)])->values()->all(),
        ]);
    }

    public function publish(Request $request, string $page): RedirectResponse
    {
        $this->known($page);
        $request->validate(['order' => ['nullable', 'array'], 'order.*' => ['integer']]);
        $today = now()->format('Y-m-d');
        $changed = 0;

        DB::transaction(function () use ($page, $today, $request, &$changed): void {
            $sections = PageSection::where('page', $page)->get()->keyBy('id');
            foreach (array_values($request->input('order', [])) as $position => $id) {
                $sections->get($id)?->setAttribute('sort_order', $position + 1);
            }
            foreach ($sections as $section) {
                if ($section->hasDraft() || ! $section->is_enabled && $section->draft !== null) {
                    $old = $section->content;
                    $section->fill([
                        'content' => [...$section->draft, 'published_on' => $today],
                        'label' => $section->draft['heading'],
                        'draft' => null,
                        'is_enabled' => true,
                    ]);
                    Audit::record('published', 'legal', $section, "Published {$section->label} in {$page}", old: $old, new: $section->content);
                    $changed++;
                }
                $section->isDirty() && $section->save();
            }
        });
        ContentCache::flush("page.{$page}");

        return back()->with('success', $changed ? "Published {$changed} ".Str::plural('change', $changed).'. The page now shows today as its update date.' : 'Order saved. There were no draft changes to publish.');
    }

    /** @return array{heading: string, body: string} */
    private function validated(Request $request): array
    {
        return $request->validate([
            'heading' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:12000'],
        ]);
    }

    private function known(string $page): void
    {
        abort_unless(array_key_exists($page, LegalPages::PAGES), 404);
    }

    private function owned(string $page, PageSection $section): void
    {
        $this->known($page);
        abort_unless($section->page === $page, 404);
    }
}
