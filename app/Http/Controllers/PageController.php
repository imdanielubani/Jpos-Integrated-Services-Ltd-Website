<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Content\FaqRepository;
use App\Content\LegalPages;
use App\Support\Seo;
use Illuminate\Contracts\View\View;

final class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about.index', [
            'seo' => new Seo(
                title: 'About Jpos Integrated Services',
                description: 'Jpos Integrated Services LTD is a Nigerian company bringing hospitality, premium spirits supply and real estate together under one brand, based in Abuja.',
                canonical: route('about'),
            ),
        ]);
    }

    public function faq(FaqRepository $faqs): View
    {
        $items = $faqs->all();

        return view('pages.faq.index', [
            'seo' => (new Seo(
                title: 'Frequently Asked Questions',
                description: 'Answers to common questions about staying in a Jpos serviced apartment, trading with our spirits division and working with Jpos on property.',
                canonical: route('faq'),
            ))->withSchema([[
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $items->map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq->question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
                ])->all(),
            ]]),
            'groups' => $items->groupBy('topic'),
        ]);
    }

    public function privacy(LegalPages $legal): View
    {
        return $this->legal($legal, 'privacy', 'How Jpos Integrated Services LTD collects, uses and protects personal data, in line with the Nigeria Data Protection Act 2023.');
    }

    public function terms(LegalPages $legal): View
    {
        return $this->legal($legal, 'terms', 'The terms that apply when you use the Jpos Integrated Services website, book a serviced apartment, request a trade quote or enquire about property.');
    }

    private function legal(LegalPages $legal, string $page, string $description): View
    {
        $meta = LegalPages::PAGES[$page];

        return view('pages.legal._layout', [
            'seo' => new Seo(title: $meta['title'], description: $description, canonical: route($meta['route'])),
            'title' => $meta['title'],
            'intro' => $meta['intro'],
            'sections' => $legal->sections($page),
            'updated' => $legal->updatedOn($page),
        ]);
    }
}
