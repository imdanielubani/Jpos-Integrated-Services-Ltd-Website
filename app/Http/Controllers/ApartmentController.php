<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Content\ApartmentRepository;
use App\Content\ApartmentSearch;
use App\Support\ResponsiveImage;
use App\Support\Seo;
use App\Support\StructuredData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class ApartmentController extends Controller
{
    public function __construct(private readonly ApartmentRepository $apartments) {}

    public function index(Request $request): View
    {
        $search = ApartmentSearch::fromQuery($request->query());
        $results = $this->apartments->search($search);

        return view('pages.apartments.index', [
            'seo' => new Seo(
                title: $search->isFiltered() ? 'Apartment search results' : 'Serviced Apartments in Abuja, Lagos and Benin City',
                description: 'Browse Jpos serviced apartments for short lets and long stays. Fully furnished homes with reliable power, fast WiFi and attentive hosting.',
                canonical: route('apartments.index'),
                index: ! $search->isFiltered(),
            ),
            'search' => $search,
            'apartments' => $results,
            'total' => $this->apartments->all()->count(),
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        $apartment = $this->apartments->findOrFail($slug);
        $search = ApartmentSearch::fromQuery($request->query());

        return view('pages.apartments.show', [
            'seo' => (new Seo(
                title: $apartment->area === $apartment->city ? "{$apartment->name}, {$apartment->city}" : "{$apartment->name}, {$apartment->area}, {$apartment->city}",
                description: $apartment->summary,
                canonical: route('apartments.show', $apartment->slug),
                image: ResponsiveImage::make($apartment->photos[0]['src'])->url(1200),
            ))->withSchema(StructuredData::apartment($apartment)),
            'apartment' => $apartment,
            'search' => $search,
            'related' => $this->apartments->related($apartment),
            'blocked' => array_map(fn (array $range): array => [
                'from' => $range['from']->format('Y-m-d'),
                'to' => $range['to']->format('Y-m-d'),
            ], $this->apartments->blockedRanges($apartment)),
        ]);
    }
}
