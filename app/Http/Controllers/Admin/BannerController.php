<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Http\Controllers\Controller;
use App\Media\PhotoInput;
use App\Models\Banner;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Page header photos and the homepage promotion strip, with optional schedules. */
final class BannerController extends Controller
{
    public function index(): View
    {
        return view('admin.banners.index', ['banners' => Banner::orderBy('placement')->orderBy('sort_order')->orderByDesc('id')->get()]);
    }

    public function create(): View
    {
        return $this->form(new Banner(['is_enabled' => true, 'placement' => 'home_promo']));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save(new Banner, $request);

        return to_route('admin.banners.index')->with('success', 'Banner saved.');
    }

    public function edit(Banner $banner): View
    {
        return $this->form($banner);
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $this->save($banner, $request);

        return to_route('admin.banners.index')->with('success', 'Banner saved.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        Audit::record('deleted', 'branding', $banner, "Deleted the banner {$banner->title}", old: $banner->only(['placement', 'title', 'image']));
        $banner->delete();

        return to_route('admin.banners.index')->with('success', 'Banner deleted. The page shows its standard photo again.');
    }

    private function form(Banner $banner): View
    {
        return view('admin.banners.form', [
            'banner' => $banner,
            'photos' => $banner->image ? PhotoInput::forForm([['src' => $banner->image, 'alt' => (string) $banner->alt]]) : [],
            'tz' => config('jpos.admin.timezone'),
        ]);
    }

    private function save(Banner $banner, Request $request): void
    {
        $request->merge(['is_enabled' => $request->boolean('is_enabled')]);
        $data = $request->validate([
            'placement' => ['required', Rule::in(array_keys(Banner::PLACEMENTS))],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:300'],
            'link_url' => ['nullable', 'string', 'max:300', 'regex:#^(/(?!/)[^\s]*|https://[^\s]+)$#'],
            'link_label' => ['nullable', 'string', 'max:40'],
            'is_enabled' => ['boolean'],
            'starts_at' => ['nullable', 'date_format:Y-m-d\TH:i'],
            'ends_at' => ['nullable', 'date_format:Y-m-d\TH:i', 'after:starts_at'],
            ...PhotoInput::rules('photos', 1),
        ], ['link_url.regex' => 'Use a path that starts with / or a full address that starts with https://.']);

        $photo = $data['photos'][0] ?? null;
        if (! $photo && $data['placement'] !== 'home_promo') {
            back()->withErrors(['photos' => 'A page header banner needs a photo.'])->withInput()->throwResponse();
        }

        $tz = config('jpos.admin.timezone');
        $banner->fill([
            ...collect($data)->except(['photos', 'starts_at', 'ends_at'])->all(),
            'image' => $photo['src'] ?? null,
            'alt' => $photo['alt'] ?? null,
            // Times are entered in Lagos time and stored in UTC.
            'starts_at' => isset($data['starts_at']) ? CarbonImmutable::parse($data['starts_at'], $tz)->utc() : null,
            'ends_at' => isset($data['ends_at']) ? CarbonImmutable::parse($data['ends_at'], $tz)->utc() : null,
        ]);
        Audit::save('branding', $banner, ($banner->exists ? 'Updated' : 'Created')." the banner {$banner->title}");
    }
}
