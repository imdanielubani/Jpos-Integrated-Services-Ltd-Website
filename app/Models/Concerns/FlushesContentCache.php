<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Content\ContentCache;

/**
 * Clears the cached public content whenever a record is saved, deleted or
 * restored, so the website shows changes straight away.
 */
trait FlushesContentCache
{
    abstract public static function contentSources(): array;

    protected static function bootFlushesContentCache(): void
    {
        $flush = fn () => ContentCache::flush(...static::contentSources());

        static::saved($flush);
        static::deleted($flush);

        if (method_exists(static::class, 'restored')) {
            static::restored($flush);
        }
    }
}
