<?php

declare(strict_types=1);

namespace App\Content;

use App\Models\PageSection;

/**
 * The homepage sections, their order, whether each is shown, and the
 * headings and introductions editors may change. Text left empty falls
 * back to the wording below, so the page is never left with blank headings.
 */
final class HomeSections
{
    /** @var array<string, array{label: string, fixed?: bool, fields: array<string, array{0: string, 1: string, 2?: string}>}> */
    public const SECTIONS = [
        'hero' => ['label' => 'Hero', 'fixed' => true, 'fields' => [
            'eyebrow' => ['Small line above the heading', 'Jpos Apartments · Abuja · Lagos · Benin City'],
            'title_lead' => ['Heading, first part (shown lighter)', 'Serviced apartments,'],
            'title' => ['Heading, second part', 'curated for the way you stay.'],
            'intro' => ['Introduction', 'Fully furnished homes with 24/7 power, fast WiFi and a hosting team that answers. Stay for a weekend, a month or longer.', 'textarea'],
        ]],
        'divisions' => ['label' => 'Three divisions', 'fields' => [
            'eyebrow' => ['Small line above the heading', 'Three divisions, one standard'],
            'title' => ['Heading', 'Where you stay, what you serve and where you invest.'],
            'intro' => ['Introduction', 'Jpos Integrated Services brings hospitality, trade supply and property under one name, so the care you find in our apartments carries through everything we do.', 'textarea'],
        ]],
        'featured-apartments' => ['label' => 'Featured apartments', 'fields' => [
            'eyebrow' => ['Small line above the heading', 'Featured apartments'],
            'title' => ['Heading', 'Homes our guests return to.'],
        ]],
        'spirits-band' => ['label' => 'Premium spirits', 'fields' => [
            'title' => ['Heading', 'A portfolio poured with intent.'],
            'intro' => ['Introduction', 'Cognac, Champagne, tequila, mezcal, vodka and Irish whiskey, selected for the hotels, restaurants, bars and retailers we supply across Nigeria.', 'textarea'],
        ]],
        'real-estate' => ['label' => 'Real estate', 'fields' => [
            'eyebrow' => ['Small line above the heading', 'Real Estate'],
            'title' => ['Heading', 'Buy, rent or invest with people who know the ground.'],
            'intro' => ['Introduction', 'Homes, land and commercial space for sale and rent. Tell us what you need and our team will match you with the right property.', 'textarea'],
        ]],
        'about' => ['label' => 'About and reviews', 'fields' => [
            'eyebrow' => ['Small line above the heading', 'About Jpos Integrated'],
            'title' => ['Heading', 'Your comfort, our priority.'],
            'intro' => ['Introduction', "Jpos Integrated Services LTD is an Abuja based company curating luxury experiences across hospitality, property and trade.\n\nWhether you are staying a few nights, stocking a bar or looking for land, you deal with one team that holds every part of the business to the same standard.", 'textarea'],
        ]],
    ];

    /**
     * The sections visitors see, in order, with their text.
     *
     * @return list<array{key: string, text: array<string, string>}>
     */
    public function published(): array
    {
        return ContentCache::remember('page.home', fn (): array => $this->build(false));
    }

    /** @return list<array{key: string, text: array<string, string>}> */
    public function withDrafts(): array
    {
        return $this->build(true);
    }

    /**
     * The published text of one section, for pages that reuse it. Falls back
     * to the default wording when the section is hidden on the homepage.
     *
     * @return array<string, string>
     */
    public function text(string $key): array
    {
        return collect($this->published())->firstWhere('key', $key)['text'] ?? self::defaults($key);
    }

    /** Creates any section missing from the database, keeping existing ones. */
    public function sync(): void
    {
        $order = 0;
        foreach (self::SECTIONS as $key => $section) {
            $order++;
            PageSection::firstOrCreate(['page' => 'home', 'key' => $key], [
                'label' => $section['label'], 'content' => [], 'sort_order' => $order, 'is_enabled' => true,
            ]);
        }
    }

    /** @return array<string, string> */
    public static function defaults(string $key): array
    {
        return array_map(fn (array $field): string => $field[1], self::SECTIONS[$key]['fields'] ?? []);
    }

    /** @return list<array{key: string, text: array<string, string>}> */
    private function build(bool $drafts): array
    {
        $rows = PageSection::where('page', 'home')->get()->keyBy('key');

        return collect(self::SECTIONS)
            ->map(function (array $section, string $key) use ($rows, $drafts): ?array {
                $row = $rows->get($key);
                if ($row && ! $row->is_enabled && empty($section['fixed'])) {
                    return null;
                }
                $saved = ($drafts ? ($row?->draft ?? $row?->content) : $row?->content) ?? [];
                $text = self::defaults($key);
                foreach ($text as $field => $default) {
                    $value = trim((string) ($saved[$field] ?? ''));
                    $text[$field] = $value !== '' ? $value : $default;
                }

                return ['key' => $key, 'text' => $text, 'order' => ! empty($section['fixed']) ? 0 : ($row?->sort_order ?? 99)];
            })
            ->filter()->sortBy('order')
            ->map(fn (array $s): array => ['key' => $s['key'], 'text' => $s['text']])
            ->values()->all();
    }
}
