<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Content\BrandRepository;
use App\Support\AgeGate;
use App\Support\Seo;
use App\Support\StructuredData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class SpiritsController extends Controller
{
    public function __construct(private readonly BrandRepository $brands) {}

    public function ageCheck(Request $request): View|RedirectResponse
    {
        $redirect = AgeGate::safeRedirect($request->query('redirect'), route('spirits.index', absolute: false));

        if (AgeGate::passed($request)) {
            return redirect($redirect);
        }

        return view('pages.spirits.age-check', [
            'seo' => new Seo(
                title: 'Confirm your age',
                description: 'The Jpos premium spirits portfolio is available to trade buyers aged 18 and over.',
                canonical: route('spirits.age'),
                index: false,
            ),
            'redirect' => $redirect,
        ]);
    }

    public function confirmAge(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'confirm' => ['required', 'in:yes,no'],
            'redirect' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['confirm'] === 'no') {
            return redirect()->route('home')->with('notice', 'Our spirits portfolio is only available to visitors aged 18 and over.');
        }

        $target = AgeGate::safeRedirect($validated['redirect'] ?? null, route('spirits.index', absolute: false));

        return redirect($target)->withCookie(AgeGate::cookie());
    }

    public function index(): View
    {
        return view('pages.spirits.index', [
            'seo' => new Seo(
                title: 'Premium Spirits for the Hospitality Trade',
                description: 'Cognac, Champagne, tequila, mezcal, vodka and Irish whiskey supplied to hotels, restaurants, bars, retailers and distributors in Nigeria. Trade only.',
                canonical: route('spirits.index'),
            ),
            'brands' => $this->brands->all()->sortBy('sort_order')->values(),
        ]);
    }

    public function catalogue(Request $request): View
    {
        $category = $request->query('category');
        $all = $this->brands->all()->sortBy('sort_order')->values();
        $categories = $all->pluck('category')->unique()->values();
        $category = $categories->contains($category) ? $category : null;

        return view('pages.spirits.catalogue', [
            'seo' => new Seo(
                title: 'Spirits Brand Catalogue',
                description: 'The full Jpos trade portfolio: B&D Cognac, Lord Ascalon Champagne, Padre Azul tequila, Xiaman mezcal, Neft Vodka, Teeling Whiskey and Buen Amigo.',
                canonical: route('spirits.brands'),
            ),
            'brands' => $category ? $all->where('category', $category)->values() : $all,
            'categories' => $categories,
            'category' => $category,
        ]);
    }

    public function brand(string $slug): View
    {
        $brand = $this->brands->findOrFail($slug);

        return view('pages.spirits.brand', [
            'seo' => (new Seo(
                title: "{$brand->name} — {$brand->style}",
                description: Str::limit($brand->story, 155),
                canonical: route('spirits.brand', $brand->slug),
                type: 'product',
            ))->withSchema(StructuredData::brand($brand)),
            'brand' => $brand,
            'related' => $this->brands->related($brand, 3),
        ]);
    }
}
