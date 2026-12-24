<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Admin\Reorder;
use App\Audit\Audit;
use App\Content\HomeSections;
use App\Content\PageContent;
use App\Http\Controllers\Controller;
use App\Media\PhotoInput;
use App\Models\PageSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Content → Pages: the wording, pictures and video of every public page.
 * Changes are saved as drafts, previewed on the real page and published
 * together. Homepage sections can also be hidden and reordered, which
 * applies straight away.
 */
final class PageController extends Controller
{
    /** Largest background video, in kilobytes. */
    private const MAX_VIDEO_KB = 40 * 1024;

    private const TEXT_MAX = 300;

    private const TEXTAREA_MAX = 3000;

    public function index(): View
    {
        $drafts = PageSection::whereNotNull('draft')->get(['page'])->countBy('page');

        return view('admin.pages.index', [
            'pages' => collect(PageContent::pages())->map(fn (array $page, string $key): array => [
                'key' => $key, 'label' => $page['label'], 'url' => route($page['route']),
                'sections' => count($page['sections']), 'drafts' => $drafts[$key] ?? 0,
            ])->values(),
        ]);
    }

    public function edit(string $page): View
    {
        $definition = $this->definition($page);
        PageContent::sync($page);
        $rows = PageSection::where('page', $page)->get()->keyBy('key');

        return view('admin.pages.edit', [
            'page' => $page,
            'definition' => $definition,
            'rows' => collect(array_keys($definition['sections']))->map(fn (string $key): PageSection => $rows[$key])->values(),
            'movable' => $page === 'home'
                ? $rows->reject(fn (PageSection $row): bool => HomeSections::isFixed($row->key) || $row->key === 'seo')->sortBy('sort_order')->values()
                : collect(),
        ]);
    }

    public function update(Request $request, string $page, PageSection $section): RedirectResponse
    {
        $fields = $this->sectionFields($page, $section);
        $request->validate($this->rules($fields), $this->messages(), $this->attributes($fields));

        $current = $section->draft ?? $section->content ?? [];
        $defaults = PageContent::defaults($page, $section->key);
        $draft = [];
        foreach ($fields as $name => $field) {
            $type = $field[2] ?? 'text';
            $value = match ($type) {
                'group' => null,
                'image' => $this->image($request->input($name)),
                'video' => $this->video($request, $name, $current[$name] ?? null),
                default => trim((string) $request->input($name, '')),
            };
            // Only what differs from the standard content is stored.
            $keep = $value !== null && ($value !== '' || $type === 'video') && $value !== ($defaults[$name] ?? null);
            if ($keep) {
                $draft[$name] = $value;
            }
        }

        $section->update(['draft' => $draft === ($section->content ?? []) ? null : $draft]);
        Audit::record('draft_saved', 'content', $section, "Saved a draft of the {$this->label($page)} {$section->label} section", old: $section->content, new: $draft);

        return back()->with('success', 'Draft saved. Preview it, then publish.')->withFragment("section-{$section->key}");
    }

    public function publish(string $page): RedirectResponse
    {
        $this->definition($page);
        $count = 0;
        PageSection::where('page', $page)->whereNotNull('draft')->get()->each(function (PageSection $section) use (&$count, $page): void {
            $old = $section->content;
            $section->update(['content' => $section->draft, 'draft' => null]);
            Audit::record('published', 'content', $section, "Published the {$this->label($page)} {$section->label} section", old: $old, new: $section->content);
            $count++;
        });

        return back()->with('success', $count ? "Published. The {$this->label($page)} page shows the changes now." : 'There were no drafts to publish.');
    }

    public function discard(string $page, PageSection $section): RedirectResponse
    {
        $this->sectionFields($page, $section);
        $section->update(['draft' => null]);

        return back()->with('success', 'Draft discarded.');
    }

    /** Returns a section to the standard wording and pictures, as a draft to publish. */
    public function reset(string $page, PageSection $section): RedirectResponse
    {
        $this->sectionFields($page, $section);
        $section->update(['draft' => ($section->content ?? []) === [] ? null : []]);

        return back()->with('success', 'The standard content is ready as a draft. Publish to use it.');
    }

    public function toggle(string $page, PageSection $section): RedirectResponse
    {
        $this->sectionFields($page, $section);
        abort_unless($page === 'home', 404);
        abort_if(HomeSections::isFixed($section->key), 422, 'The hero is always shown.');
        $section->is_enabled = ! $section->is_enabled;
        Audit::save('content', $section, ($section->is_enabled ? 'Showed' : 'Hid')." the homepage {$section->label} section");

        return back()->with('success', $section->is_enabled ? "{$section->label} is shown on the homepage." : "{$section->label} is hidden from the homepage.");
    }

    public function reorder(Request $request, string $page): RedirectResponse
    {
        abort_unless($page === 'home', 404);
        Reorder::apply($request, PageSection::class, 'content', 'Changed the order of the homepage sections');

        return back()->with('success', 'Order saved. The homepage shows it now.');
    }

    /** Shows the real page with saved drafts, to this editor only. */
    public function preview(Request $request, string $page): RedirectResponse
    {
        $definition = $this->definition($page);
        $request->session()->put(PageContent::SESSION_PREVIEW, true);

        return redirect()->route($definition['route']);
    }

    public function stopPreview(Request $request): RedirectResponse
    {
        $request->session()->forget(PageContent::SESSION_PREVIEW);

        return back(fallback: route('home'));
    }

    /** @return array<string, mixed> */
    private function definition(string $page): array
    {
        return PageContent::page($page) ?? abort(404);
    }

    /** @return array<string, array{0: string, 1: mixed, 2?: string}> */
    private function sectionFields(string $page, PageSection $section): array
    {
        $this->definition($page);
        abort_unless($section->page === $page && PageContent::fields($page, $section->key) !== [], 404);

        return PageContent::fields($page, $section->key);
    }

    private function label(string $page): string
    {
        return (string) PageContent::page($page)['label'];
    }

    /** @return array<string, mixed> */
    private function rules(array $fields): array
    {
        $rules = [];
        foreach ($fields as $name => $field) {
            match ($field[2] ?? 'text') {
                'group' => null,
                'textarea' => $rules[$name] = ['nullable', 'string', 'max:'.self::TEXTAREA_MAX],
                // A background picture may be decorative, so its description is optional.
                'image' => $rules = [...$rules, ...PhotoInput::rules($name, 1), "{$name}.*.alt" => ['nullable', 'string', 'max:300']],
                'video' => $rules = [...$rules,
                    "{$name}_mode" => ['required', Rule::in(['keep', 'standard', 'none', 'upload'])],
                    "{$name}_file" => ['nullable', "required_if:{$name}_mode,upload", 'file', 'mimetypes:video/mp4,video/webm', 'max:'.self::MAX_VIDEO_KB],
                ],
                default => $rules[$name] = ['nullable', 'string', 'max:'.self::TEXT_MAX],
            };
        }

        return $rules;
    }

    /** @return array<string, string> */
    private function messages(): array
    {
        return [
            '*_file.mimetypes' => 'The video must be an MP4 or WebM file.',
            '*_file.max' => 'The video must be smaller than 40 MB. Shorter clips load faster for visitors too.',
            '*_file.required_if' => 'Choose a video file to upload.',
        ];
    }

    /** @return array<string, string> */
    private function attributes(array $fields): array
    {
        return collect($fields)->mapWithKeys(fn (array $field, string $name): array => [$name => strtolower($field[0])])->all();
    }

    /** @return array{src: string, alt: string}|null */
    private function image(mixed $input): ?array
    {
        $photo = is_array($input) ? ($input[0] ?? null) : null;

        return is_array($photo) && filled($photo['src'] ?? null)
            ? ['src' => (string) $photo['src'], 'alt' => trim((string) ($photo['alt'] ?? ''))]
            : null;
    }

    /** The stored video path, '' for no video, or null for the standard video. */
    private function video(Request $request, string $name, mixed $current): ?string
    {
        return match ($request->input("{$name}_mode")) {
            'none' => '',
            'standard' => null,
            'upload' => $this->storeVideo($request->file("{$name}_file")),
            default => is_string($current) ? $current : null,
        };
    }

    private function storeVideo(UploadedFile $file): string
    {
        $extension = $file->getMimeType() === 'video/webm' ? 'webm' : 'mp4';
        $path = $file->storeAs('page-videos', bin2hex(random_bytes(12)).'.'.$extension, 'public');

        return 'storage/'.$path;
    }
}
