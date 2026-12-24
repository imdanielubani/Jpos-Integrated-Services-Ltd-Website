<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Branding\Branding;
use App\Http\Controllers\Controller;
use App\Media\PhotoInput;
use App\Models\SettingRevision;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class BrandingController extends Controller
{
    public function __construct(private readonly Branding $branding) {}

    public function edit(): View
    {
        $draft = $this->branding->draft();

        return view('admin.branding.edit', [
            'draft' => $draft,
            'live' => $this->branding->live(),
            'hasDraft' => $this->branding->hasDraft(),
            'logo' => $draft['logo'] ? PhotoInput::forForm([['src' => $draft['logo'], 'alt' => config('jpos.name')]]) : [],
            'revisions' => SettingRevision::with('user:id,name')->where('group', 'branding')->latest()->limit(10)->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $colourRule = ['required', 'regex:/^#[0-9a-fA-F]{6}$/'];
        $data = $request->validate([
            ...collect(Branding::COLOURS)->mapWithKeys(fn ($c, string $key): array => [$key => $colourRule])->all(),
            'display_font' => ['required', Rule::in(array_keys(Branding::DISPLAY_FONTS))],
            'body_font' => ['required', Rule::in(array_keys(Branding::BODY_FONTS))],
            ...PhotoInput::rules('photos', 1),
        ], ['regex' => 'Use a six digit colour code such as #12171c.']);

        $values = [
            ...collect($data)->except('photos')->map(fn ($v) => is_string($v) ? strtolower($v) : $v)->all(),
            'logo' => $data['photos'][0]['src'] ?? null,
        ];
        Branding::assertReadable($values);
        $old = $this->branding->draft();
        $this->branding->saveDraft($values, $request->user());
        Audit::record('draft_saved', 'branding', null, 'Saved a branding draft', old: $old, new: $values);

        return back()->with('success', 'Draft saved. Preview it on the website, then publish.');
    }

    public function preview(Request $request): RedirectResponse
    {
        $request->session()->put(Branding::SESSION_PREVIEW, true);

        return redirect()->route('home');
    }

    public function stopPreview(Request $request): RedirectResponse
    {
        $request->session()->forget(Branding::SESSION_PREVIEW);

        return to_route('admin.branding.edit');
    }

    public function publish(Request $request): RedirectResponse
    {
        $old = $this->branding->live();
        $this->branding->publish($request->user());
        Audit::record('published', 'branding', null, 'Published new branding', old: $old, new: $this->branding->live());
        $request->session()->forget(Branding::SESSION_PREVIEW);

        return back()->with('success', 'Branding published. Every page uses it now.');
    }

    public function discard(Request $request): RedirectResponse
    {
        $this->branding->saveDraft([], $request->user());

        return back()->with('success', 'Draft discarded.');
    }

    public function restore(Request $request, SettingRevision $revision): RedirectResponse
    {
        $this->branding->restoreToDraft($revision, $request->user());
        Audit::record('restored', 'branding', null, 'Restored branding from '.$revision->created_at->toDateTimeString().' into the draft');

        return back()->with('success', 'That version is now the draft. Preview and publish it to bring it back.');
    }

    public function reset(Request $request): RedirectResponse
    {
        $this->branding->saveDraft(Branding::defaults(), $request->user());

        return back()->with('success', 'The standard Jpos look is now the draft. Publish it to switch back.');
    }
}
