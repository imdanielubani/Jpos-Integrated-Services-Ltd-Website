<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Content\SiteMenus;
use App\Http\Controllers\Controller;
use App\Models\NavigationItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class NavigationController extends Controller
{
    public function index(SiteMenus $menus): View
    {
        $menus->seed();

        return view('admin.navigation.index', [
            'menus' => collect(NavigationItem::MENUS)->map(fn (string $label, string $menu) => NavigationItem::where('menu', $menu)
                ->whereNull('parent_id')->orderBy('sort_order')->with('children')->get()),
            'routes' => SiteMenus::ROUTES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);
        $parent = isset($data['parent_id']) ? NavigationItem::find($data['parent_id']) : null;
        $menu = $parent?->menu ?? 'main';

        $item = new NavigationItem([
            ...$this->linkFields($data),
            'menu' => $menu,
            'parent_id' => $parent?->id,
            'sort_order' => (int) NavigationItem::where('menu', $menu)->where('parent_id', $parent?->id)->max('sort_order') + 1,
        ]);
        Audit::save('content', $item, "Added the menu link {$item->label}");

        return back()->with('success', 'Link added.');
    }

    public function update(Request $request, NavigationItem $item): RedirectResponse
    {
        $data = $this->validated($request, $item);
        $item->fill($this->linkFields($data, $item));
        Audit::save('content', $item, "Updated the menu link {$item->label}");

        return back()->with('success', 'Link saved.');
    }

    public function toggle(NavigationItem $item): RedirectResponse
    {
        $item->is_enabled = ! $item->is_enabled;
        Audit::save('content', $item, ($item->is_enabled ? 'Showed' : 'Hid')." the menu link {$item->label}");

        return back()->with('success', $item->is_enabled ? "{$item->label} is shown." : "{$item->label} is hidden.");
    }

    public function move(Request $request, NavigationItem $item): RedirectResponse
    {
        $step = $request->validate(['direction' => ['required', Rule::in(['up', 'down'])]])['direction'] === 'up' ? -1 : 1;

        DB::transaction(function () use ($item, $step): void {
            $siblings = NavigationItem::where('menu', $item->menu)->where('parent_id', $item->parent_id)->orderBy('sort_order')->orderBy('id')->get()->values();
            $index = $siblings->search(fn (NavigationItem $s): bool => $s->is($item));
            $other = $siblings->get($index + $step);
            if (! $other) {
                return;
            }
            $order = $siblings->pluck('id')->all();
            [$order[$index], $order[$index + $step]] = [$order[$index + $step], $order[$index]];
            foreach ($order as $position => $id) {
                $sibling = $siblings->firstWhere('id', $id);
                $sibling->sort_order === $position + 1 || $sibling->update(['sort_order' => $position + 1]);
            }
        });
        Audit::record('reordered', 'content', $item, "Moved the menu link {$item->label}");

        return back();
    }

    public function destroy(NavigationItem $item): RedirectResponse
    {
        abort_if($item->is_system, 422, 'Main menu sections and footer columns can be hidden but not deleted.');
        Audit::record('deleted', 'content', $item, "Deleted the menu link {$item->label}", old: $item->only(['label', 'route_name', 'url']));
        $item->delete();

        return back()->with('success', 'Link deleted.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, ?NavigationItem $item): array
    {
        return $request->validate([
            'parent_id' => [$item ? 'prohibited' : 'nullable', 'integer', Rule::exists(NavigationItem::class, 'id')->whereNull('parent_id')],
            'label' => ['required', 'string', 'max:80'],
            'note' => ['nullable', 'string', 'max:120'],
            'route_name' => ['nullable', Rule::in(array_keys(SiteMenus::ROUTES)), 'required_without:url'],
            // A path on this website, or a full https address. Never javascript: or data: links.
            'url' => ['nullable', 'string', 'max:300', 'required_without:route_name', 'regex:#^(/(?!/)[^\s]*|https://[^\s]+)$#'],
        ], [
            'url.regex' => 'Use a path that starts with / or a full address that starts with https://.',
            'route_name.required_without' => 'Choose a page or type an address.',
            'url.required_without' => 'Choose a page or type an address.',
        ]);
    }

    /** @param array<string, mixed> $data */
    private function linkFields(array $data, ?NavigationItem $item = null): array
    {
        // Footer column headings are not links; only their label changes.
        if ($item && $item->menu === 'footer' && $item->parent_id === null) {
            return ['label' => $data['label']];
        }
        $route = $data['route_name'] ?? null;

        return [
            'label' => $data['label'],
            'note' => $data['note'] ?? null,
            'route_name' => $route,
            'url' => $route ? null : $data['url'],
        ];
    }
}
