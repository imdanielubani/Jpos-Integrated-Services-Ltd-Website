<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BrandRequest;
use App\Media\PhotoInput;
use App\Models\Brand;
use App\Support\TextList;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class BrandController extends Controller
{
    /** The Spirits tab opens the first page the administrator may use. */
    public function home(Request $request): RedirectResponse
    {
        $user = $request->user();

        return to_route(match (true) {
            $user->can('spirits.view') => 'admin.brands.index',
            $user->can('spirits.trade') => 'admin.trade.index',
            default => 'admin.quotes.index',
        });
    }

    public function index(Request $request): View
    {
        $status = $request->query('status');

        return view('admin.spirits.brands', [
            'brands' => Brand::query()
                ->when($status === 'deleted', fn ($q) => $q->onlyTrashed())
                ->when(array_key_exists((string) $status, Brand::STATUSES), fn ($q) => $q->where('status', $status))
                ->orderBy('sort_order')->orderBy('name')->get(),
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Brand(['status' => 'draft', 'sizes' => ['70cl']]));
    }

    public function store(BrandRequest $request): RedirectResponse
    {
        $brand = $this->save(new Brand, $request->validated());

        return to_route('admin.brands.edit', $brand)->with('success', "{$brand->name} created.");
    }

    public function edit(Brand $brand): View
    {
        return $this->form($brand);
    }

    public function update(BrandRequest $request, Brand $brand): RedirectResponse
    {
        $this->save($brand, $request->validated());

        return back()->with('success', 'Changes saved.');
    }

    public function destroy(Request $request, Brand $brand): RedirectResponse
    {
        abort_unless($request->user()->can('spirits.delete'), 403);
        Audit::record('deleted', 'spirits', $brand, "Deleted {$brand->name}", old: ['name' => $brand->name, 'status' => $brand->status]);
        $brand->delete();

        return to_route('admin.brands.index')->with('success', "{$brand->name} deleted. It can be restored from Deleted.");
    }

    public function restore(Request $request, int $id): RedirectResponse
    {
        abort_unless($request->user()->can('spirits.delete'), 403);
        $brand = Brand::onlyTrashed()->findOrFail($id);
        if (Brand::where('slug', $brand->slug)->exists()) {
            return back()->with('error', 'Another brand now uses this web address.');
        }
        $brand->restore();
        $brand->update(['status' => 'draft']);
        Audit::record('restored', 'spirits', $brand, "Restored {$brand->name} as a draft");

        return to_route('admin.brands.edit', $brand)->with('success', "{$brand->name} restored as a draft.");
    }

    private function form(Brand $brand): View
    {
        return view('admin.spirits.brand-form', [
            'brand' => $brand,
            'photos' => $brand->image ? PhotoInput::forForm([['src' => $brand->image, 'alt' => $brand->name.' bottle']]) : [],
            'categories' => Brand::withTrashed()->distinct()->orderBy('category')->pluck('category')->all(),
        ]);
    }

    /** @param array<string, mixed> $data */
    private function save(Brand $brand, array $data): Brand
    {
        $creating = ! $brand->exists;
        $brand->fill([
            ...collect($data)->except(['photos', 'sizes', 'serving', 'awards'])->all(),
            'sizes' => TextList::lines(str_replace(',', "\n", (string) ($data['sizes'] ?? ''))),
            'serving' => TextList::lines($data['serving'] ?? ''),
            'awards' => TextList::lines($data['awards'] ?? ''),
            'sort_order' => $data['sort_order'] ?? 0,
        ]);
        Audit::save('spirits', $brand, ($creating ? 'Created ' : 'Updated ').$brand->name);

        return $brand;
    }
}
