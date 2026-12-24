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

    /** Bumped on every flush so records held in memory are reloaded. */
    private static int $version = 0;

    public static function version(): int
    {
        return self::$version;
    }

    /**
     * @param  Closure(): list<array<string, mixed>>  $load
     * @return list<array<string, mixed>>
     */
    public static function remember(string $source, Closure $load): array
    {
        // memo() keeps each value for the rest of the request or queued job, so
        // a source read by several sections costs one cache lookup.
        return Cache::memo()->rememberForever(self::key($source), $load);
    }

    /** Drops every cached source at once, for restores and the clear cache button. */
    public static function flushAll(): void
    {
        self::$version++;
        Cache::memo()->forever(self::PREFIX.'generation', self::generation() + 1);
    }

    private static function generation(): int
    {
        return (int) Cache::memo()->get(self::PREFIX.'generation', 0);
    }

    private static function key(string $source): string
    {
        return self::PREFIX.self::generation().'.'.$source;
    }

    public static function flush(string ...$sources): void
    {
        self::$version++;
        foreach ($sources as $source) {
            Cache::memo()->forget(self::key($source));
        }
    }
}
