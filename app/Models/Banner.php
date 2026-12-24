<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\FlushesContentCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

final class Banner extends Model
{
    use FlushesContentCache;

    public static function contentSources(): array
    {
        return ['banners'];
    }

    public const PLACEMENTS = [
        'home_promo' => 'Homepage promotion strip',
        'apartments_header' => 'Apartments page header',
        'spirits_header' => 'Spirits page header',
        'real_estate_header' => 'Real estate page header',
        'insights_header' => 'Insights page header',
        'about_header' => 'About page header',
        'contact_header' => 'Contact page header',
        'faq_header' => 'FAQ page header',
    ];

    protected $fillable = [
        'placement', 'title', 'image', 'mobile_image', 'alt', 'description', 'link_url', 'link_label',
        'is_enabled', 'starts_at', 'ends_at', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean', 'starts_at' => 'datetime', 'ends_at' => 'datetime'];
    }

    /** Enabled, and inside its schedule when one is set. */
    public function scopeLive(Builder $query): Builder
    {
        return $query->where('is_enabled', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', now()));
    }
}
