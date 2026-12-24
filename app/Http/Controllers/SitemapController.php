<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Content\ApartmentRepository;
use App\Content\PostRepository;
use App\Content\PropertyRepository;
use Illuminate\Http\Response;

final class SitemapController extends Controller
{
    public function __invoke(
        ApartmentRepository $apartments,
        PropertyRepository $properties,
        PostRepository $posts,
    ): Response {
        // Spirits pages sit behind the age check and are left out on purpose.
        $static = collect([
            'home', 'apartments.index', 'real-estate.index', 'real-estate.listings', 'real-estate.list',
            'about', 'contact', 'faq', 'blog.index', 'privacy', 'terms',
        ])->map(fn (string $name): array => ['loc' => route($name), 'lastmod' => null]);

        $urls = $static
            ->merge($apartments->all()->map(fn ($item) => ['loc' => route('apartments.show', $item->slug), 'lastmod' => null]))
            ->merge($properties->all()->map(fn ($item) => ['loc' => route('real-estate.show', $item->slug), 'lastmod' => $item->listed_at]))
            ->merge($posts->all()->map(fn ($item) => ['loc' => route('blog.show', $item->slug), 'lastmod' => $item->published_at]));

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = app()->isProduction() && ! config('jpos.preview_mode')
            ? ['User-agent: *', 'Disallow: /apartments/*/book', 'Disallow: /spirits/', '', 'Sitemap: '.route('sitemap')]
            // Preview and staging builds stay out of search results.
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
