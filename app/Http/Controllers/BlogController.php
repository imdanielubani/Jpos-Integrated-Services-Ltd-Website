<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Content\PostRepository;
use App\Support\Seo;
use Illuminate\Contracts\View\View;

final class BlogController extends Controller
{
    public function __construct(private readonly PostRepository $posts) {}

    public function index(): View
    {
        return view('pages.blog.index', [
            'seo' => new Seo(
                title: 'Insights: Stays, Hospitality and Property in Nigeria',
                description: 'Guides and insights from Jpos Integrated on short let living, the hospitality trade and buying property in Nigeria.',
                canonical: route('blog.index'),
            ),
            'posts' => $this->posts->all()->sortByDesc('published_at')->values(),
        ]);
    }

    public function show(string $slug): View
    {
        $post = $this->posts->findOrFail($slug);

        return view('pages.blog.show', [
            'seo' => (new Seo(
                title: $post->title,
                description: $post->excerpt,
                canonical: route('blog.show', $post->slug),
                type: 'article',
            ))->withSchema([[
                '@context' => 'https://schema.org',
                '@type' => 'Article',
                'headline' => $post->title,
                'description' => $post->excerpt,
                'datePublished' => $post->published_at,
                'author' => ['@type' => 'Organization', 'name' => config('jpos.name')],
                'publisher' => ['@id' => url('/').'#organization'],
                'mainEntityOfPage' => route('blog.show', $post->slug),
            ]]),
            'post' => $post,
            'related' => $this->posts->related($post, 2),
        ]);
    }
}
