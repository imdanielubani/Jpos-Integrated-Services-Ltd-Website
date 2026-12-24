<?php

declare(strict_types=1);

namespace App\Models;

use App\Content\ContentCache;
use Illuminate\Database\Eloquent\Model;

/**
 * An editable block of a page, such as the homepage hero. Content is a set
 * of named fields; a saved draft is kept apart until it is published.
 */
final class PageSection extends Model
{
    protected $fillable = ['page', 'key', 'label', 'content', 'draft', 'is_enabled', 'sort_order'];

    protected static function booted(): void
    {
        $flush = function (PageSection $section): void {
            ContentCache::flush("page.{$section->page}");
            ContentCache::flush("pages.{$section->page}");
            ContentCache::flush("pages.{$section->page}.layout");
        };
        self::saved($flush);
        self::deleted($flush);
    }

    public function hasDraft(): bool
    {
        return $this->draft !== null && $this->draft !== $this->content;
    }

    protected function casts(): array
    {
        return ['content' => 'array', 'draft' => 'array', 'is_enabled' => 'boolean'];
    }
}
