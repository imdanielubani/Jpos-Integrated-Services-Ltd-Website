<?php

declare(strict_types=1);

namespace App\Content;

use App\Models\NavigationItem;
use Illuminate\Support\Facades\DB;

/**
 * The header and footer menus. Stored links are either a public route,
 * or a path or https address typed by an editor (saved in url).
 */
final class SiteMenus
{
    /** Public pages editors can link to, route name => label. */
    public const ROUTES = [
        'home' => 'Home', 'apartments.index' => 'Apartments', 'spirits.index' => 'Spirits', 'spirits.brands' => 'Spirits brands',
        'spirits.quote' => 'Request a quote', 'spirits.distributor' => 'Become a distributor', 'spirits.trade' => 'Open a trade account',
        'real-estate.index' => 'Real estate', 'real-estate.listings' => 'Property listings', 'real-estate.list' => 'List your property',
        'about' => 'About', 'contact' => 'Contact', 'blog.index' => 'Insights', 'faq' => 'FAQ', 'privacy' => 'Privacy policy', 'terms' => 'Terms',
    ];

    /** @return list<array<string, mixed>> enabled top level items with enabled children */
    public function tree(string $menu): array
    {
        return ContentCache::remember("navigation.{$menu}", fn (): array => NavigationItem::where('menu', $menu)
            ->whereNull('parent_id')->where('is_enabled', true)->orderBy('sort_order')
            ->with(['children' => fn ($q) => $q->where('is_enabled', true)])->get()
            ->map(fn (NavigationItem $item): array => [
                ...$this->link($item),
                'group_key' => $item->group_key,
                'children' => $item->children->map(fn (NavigationItem $child): array => $this->link($child))->values()->all(),
            ])->all());
    }

    /** Imports the starting menus when a menu has no items yet. */
    public function seed(): void
    {
        $data = require resource_path('data/navigation.php');

        DB::transaction(function () use ($data): void {
            if (! NavigationItem::where('menu', 'main')->exists()) {
                foreach ($data['main'] as $order => [$label, $route, $params, $note, $children]) {
                    $parent = $this->create('main', null, $label, $route, $params, $note, $order + 1, true);
                    foreach ($children as $i => [$cLabel, $cRoute, $cParams, $cNote]) {
                        $this->create('main', $parent->id, $cLabel, $cRoute, $cParams, $cNote, $i + 1, false);
                    }
                }
            }
            if (! NavigationItem::where('menu', 'footer')->exists()) {
                $order = 0;
                foreach ($data['footer'] as $key => [$label, $links]) {
                    $group = NavigationItem::create(['menu' => 'footer', 'group_key' => $key, 'label' => $label, 'is_system' => true, 'sort_order' => ++$order]);
                    foreach ($links as $i => [$cLabel, $cRoute, $cParams, $cNote]) {
                        $this->create('footer', $group->id, $cLabel, $cRoute, $cParams, $cNote, $i + 1, false);
                    }
                }
            }
        });
    }

    /** @return array{label: string, note: ?string, url: string, route: ?string} */
    private function link(NavigationItem $item): array
    {
        return ['label' => $item->label, 'note' => $item->note, 'url' => $item->href(), 'route' => $item->route_name];
    }

    /** @param array<string, string> $params */
    private function create(string $menu, ?int $parent, string $label, string $route, array $params, ?string $note, int $order, bool $system): NavigationItem
    {
        return NavigationItem::create([
            'menu' => $menu, 'parent_id' => $parent, 'label' => $label, 'note' => $note, 'sort_order' => $order, 'is_system' => $system,
            // Links with parameters are stored as a path so the filter survives.
            'route_name' => $params === [] ? $route : null,
            'url' => $params === [] ? null : route($route, $params, false),
        ]);
    }
}
