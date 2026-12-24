<?php

declare(strict_types=1);

namespace App\Content;

use App\Models\PageSection;

/**
 * The homepage sections in order, without the hidden ones. Their wording,
 * pictures and video are defined with every other page in
 * resources/data/pages.php and edited in Content → Pages.
 */
final class HomeSections
{
    private const PAGE = 'home';

    /**
     * The sections visitors see, in order, with their content.
     *
     * @return list<array{key: string, text: array<string, mixed>}>
     */
    public function published(): array
    {
        return $this->build(PageContent::for(self::PAGE));
    }

    /** @return list<array{key: string, text: array<string, mixed>}> */
    public function withDrafts(): array
    {
        return $this->published();
    }

    /**
     * The content of one section, for pages that reuse it, even when the
     * section is hidden on the homepage.
     *
     * @return array<string, mixed>
     */
    public function text(string $key): array
    {
        return PageContent::section(self::PAGE, $key);
    }

    public function sync(): void
    {
        PageContent::sync(self::PAGE);
    }

    public static function isFixed(string $key): bool
    {
        return ! empty(PageContent::page(self::PAGE)['sections'][$key]['fixed']);
    }

    /**
     * @param  array<string, array<string, mixed>>  $content
     * @return list<array{key: string, text: array<string, mixed>}>
     */
    private function build(array $content): array
    {
        $rows = ContentCache::remember('pages.home.layout', fn (): array => PageSection::where('page', self::PAGE)
            ->get(['key', 'is_enabled', 'sort_order'])->map->only(['key', 'is_enabled', 'sort_order'])->values()->all());
        $rows = collect($rows)->keyBy('key');

        return collect($content)
            ->except('seo')
            ->map(function (array $text, string $key) use ($rows): ?array {
                $row = $rows->get($key);
                if ($row && ! $row['is_enabled'] && ! self::isFixed($key)) {
                    return null;
                }

                return ['key' => $key, 'text' => $text, 'order' => self::isFixed($key) ? 0 : ($row['sort_order'] ?? 99)];
            })
            ->filter()->sortBy('order')
            ->map(fn (array $s): array => ['key' => $s['key'], 'text' => $s['text']])
            ->values()->all();
    }
}
