<?php

declare(strict_types=1);

namespace App\Content;

use App\Models\Banner;
use Carbon\CarbonImmutable;

/**
 * Page header images and the homepage promotion strip. Enabled banners are
 * cached; their schedule is checked on every request so start and end
 * times take effect without anyone saving again.
 */
final class Banners
{
    /** @return array<string, mixed>|null */
    public static function live(string $placement): ?array
    {
        $now = CarbonImmutable::now();

        return collect(ContentCache::remember('banners', fn (): array => Banner::where('is_enabled', true)
            ->orderBy('sort_order')->orderByDesc('id')->get()
            ->map(fn (Banner $b): array => [
                ...$b->only(['placement', 'title', 'image', 'mobile_image', 'alt', 'description', 'link_url', 'link_label']),
                'starts_at' => $b->starts_at?->toIso8601String(),
                'ends_at' => $b->ends_at?->toIso8601String(),
            ])->all()))
            ->first(fn (array $b): bool => $b['placement'] === $placement
                && ($b['starts_at'] === null || CarbonImmutable::parse($b['starts_at'])->lte($now))
                && ($b['ends_at'] === null || CarbonImmutable::parse($b['ends_at'])->gt($now)));
    }

    /** The live header image for a page, or the page's own photo. */
    public static function headerImage(string $placement, string $default): string
    {
        return self::live($placement)['image'] ?? $default;
    }
}
