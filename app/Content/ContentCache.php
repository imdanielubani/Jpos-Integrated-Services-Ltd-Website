<?php

declare(strict_types=1);

namespace App\Content;

use Closure;
use Illuminate\Support\Facades\Cache;

/**
 * Published content is read once and cached until an administrator changes
 * it. Every save or delete of a content record clears its source.
 */
final class ContentCache
{
    private const PREFIX = 'content.v1.';

    /**
     * @param  Closure(): list<array<string, mixed>>  $load
     * @return list<array<string, mixed>>
     */
    public static function remember(string $source, Closure $load): array
    {
        return Cache::rememberForever(self::PREFIX.$source, $load);
    }

    public static function flush(string ...$sources): void
    {
        foreach ($sources as $source) {
            Cache::forget(self::PREFIX.$source);
        }
    }
}
