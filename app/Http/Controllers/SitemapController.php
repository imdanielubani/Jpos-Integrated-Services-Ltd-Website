<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Content\ApartmentRepository;
use App\Content\BrandRepository;
use App\Content\PostRepository;
use App\Content\PropertyRepository;
use Illuminate\Http\Response;

final class SitemapController extends Controller
{
    public function __invoke(
        ApartmentRepository $apartments,
        BrandRepository $brands,
        PropertyRepository $properties,
        PostRepository $posts,
    ): Response {
        $static = collect([
            'home', 'apartments.index', 'spirits.index', 'spirits.brands', 'spirits.quote', 'spirits.distributor',
            'spirits.trade', 'real-estate.index', 'real-estate.listings', 'real-estate.list', 'about', 'contact',
            'faq', 'blog.index', 'privacy', 'terms',
        ])->map(fn (string $name): string => route($name));

        $urls = $static
            ->merge($apartments->all()->map(fn ($item) => route('apartments.show', $item->slug)))
            ->merge($brands->all()->map(fn ($item) => route('spirits.brand', $item->slug)))
            ->merge($properties->all()->map(fn ($item) => route('real-estate.show', $item->slug)))
            ->merge($posts->all()->map(fn ($item) => route('blog.show', $item->slug)));

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
