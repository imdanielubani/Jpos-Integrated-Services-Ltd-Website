<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Content\ApartmentRepository;
use App\Content\BrandRepository;
use App\Content\HomeSections;
use App\Content\PropertyRepository;
use App\Content\TestimonialRepository;
use App\Support\Seo;
use Illuminate\Contracts\View\View;

final class HomeController extends Controller
{
    public function __invoke(
        ApartmentRepository $apartments,
        BrandRepository $brands,
        PropertyRepository $properties,
        TestimonialRepository $testimonials,
        HomeSections $sections,
    ): View {
        return view('pages.home.index', [
            'seo' => new Seo(
                title: 'Jpos Integrated | Serviced Apartments, Premium Spirits & Real Estate',
                description: 'Serviced apartments in Abuja, Lagos and Benin City, premium spirits supply for the hospitality trade, and real estate for sale and rent, all from Jpos Integrated Services LTD.',
                canonical: route('home'),
            ),
            'featuredApartments' => $apartments->featured(),
            'brands' => $brands->all(),
            'featuredProperties' => $properties->featured(),
            'testimonials' => $testimonials->all(),
            'sections' => $sections->published(),
        ]);
    }
}
