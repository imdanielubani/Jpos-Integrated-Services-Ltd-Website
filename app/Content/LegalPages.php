<?php

declare(strict_types=1);

namespace App\Content;

use App\Models\PageSection;

/** The published sections of the privacy policy and the terms. */
final class LegalPages
{
    public const PAGES = [
        'privacy' => [
            'title' => 'Privacy Policy',
            'intro' => 'How we collect, use and protect your personal data, in line with the Nigeria Data Protection Act 2023.',
            'route' => 'privacy',
        ],
        'terms' => [
            'title' => 'Terms and Conditions',
            'intro' => 'The terms that apply when you use this website, request a stay, ask for a trade quote or enquire about property.',
            'route' => 'terms',
        ],
    ];

    /** @return list<array{key: string, heading: string, body: string, published_on: ?string}> */
    public function sections(string $page): array
    {
        return ContentCache::remember("page.{$page}", fn (): array => PageSection::where('page', $page)
            ->where('is_enabled', true)->orderBy('sort_order')->get()
            ->map(fn (PageSection $s): array => [
                'key' => $s->key,
                'heading' => (string) ($s->content['heading'] ?? $s->label),
                'body' => (string) ($s->content['body'] ?? ''),
                'published_on' => $s->content['published_on'] ?? null,
            ])->all());
    }

    /** The newest publication date of the page's sections. */
    public function updatedOn(string $page): string
    {
        return collect($this->sections($page))->pluck('published_on')->filter()->max() ?? (string) config('jpos.legal_updated');
    }
}
