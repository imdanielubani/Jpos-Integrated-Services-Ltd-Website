<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Content\PropertyFilter;
use App\Content\PropertyRepository;
use App\Http\Requests\RealEstate\ListPropertyRequest;
use App\Http\Requests\RealEstate\PropertyEnquiryRequest;
use App\Support\ResponsiveImage;
use App\Support\Seo;
use App\Support\StructuredData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class RealEstateController extends Controller
{
    public function __construct(private readonly PropertyRepository $properties) {}

    public function index(): View
    {
        return view('pages.real-estate.index', [
            'seo' => new Seo(
                title: 'Real Estate in Abuja: Buy, Rent, Land and Commercial',
                description: 'Homes, land and commercial property for sale and rent with Jpos Integrated Services. Tell us what you need, or list your property with us.',
                canonical: route('real-estate.index'),
            ),
            'featuredProperties' => $this->properties->featured(),
            'total' => $this->properties->all()->count(),
        ]);
    }

    public function listings(Request $request): View
    {
        $filter = PropertyFilter::fromQuery($request->query());

        return view('pages.real-estate.listings', [
            'seo' => new Seo(
                title: $filter->type ? PropertyRepository::TYPES[$filter->type].' | Property listings' : 'Property Listings',
                description: 'Current Jpos property listings: homes, land and commercial space for sale and rent.',
                canonical: route('real-estate.listings'),
                index: ! $filter->isFiltered(),
            ),
            'filter' => $filter,
            'properties' => $this->properties->filter($filter),
            'total' => $this->properties->all()->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $property = $this->properties->findOrFail($slug);

        return view('pages.real-estate.show', [
            'seo' => (new Seo(
                title: "{$property->title}, {$property->city}",
                description: $property->summary,
                canonical: route('real-estate.show', $property->slug),
                image: isset($property->photos[0]) ? ResponsiveImage::make($property->photos[0]['src'])->url(1200) : null,
            ))->withSchema(StructuredData::property($property)),
            'property' => $property,
            'related' => $this->properties->related($property),
            'outcome' => session("property_outcome.{$slug}"),
        ]);
    }

    public function enquire(PropertyEnquiryRequest $request, string $slug): RedirectResponse
    {
        $property = $this->properties->findOrFail($slug);
        $details = $request->details();

        return to_route('real-estate.show', $slug)
            ->with("property_outcome.{$slug}", [
                'summary' => [
                    'Property' => $property->title,
                    'Request' => PropertyEnquiryRequest::INTERESTS[$details['interest']],
                    'Name' => $details['name'],
                ],
                'whatsapp' => "Hello Jpos Integrated, I am interested in {$property->title} in {$property->city} and would like to ".lcfirst(PropertyEnquiryRequest::INTERESTS[$details['interest']]).'.',
            ])
            ->withFragment('enquire');
    }

    public function listProperty(): View
    {
        return view('pages.real-estate.list', [
            'seo' => new Seo(
                title: 'List Your Property with Jpos',
                description: 'Sell or let your home, land or commercial property with Jpos Integrated Services. Share the details and our property team will contact you.',
                canonical: route('real-estate.list'),
            ),
            'outcome' => session('property_outcome.list'),
        ]);
    }

    public function storeListing(ListPropertyRequest $request): RedirectResponse
    {
        $details = $request->details();
        $type = PropertyRepository::TYPES[$details['type']];

        return to_route('real-estate.list')
            ->with('property_outcome.list', [
                'summary' => [
                    'Listing' => $type,
                    'Location' => "{$details['area']}, {$details['city']}",
                    'Name' => $details['name'],
                ],
                'whatsapp' => "Hello Jpos Integrated, I would like to list a property with you ({$type}, {$details['area']}, {$details['city']}).",
            ])
            ->withFragment('form');
    }
}
