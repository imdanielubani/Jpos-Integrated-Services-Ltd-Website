<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Route;

/**
 * A link in the main menu or footer. System items point at pages the site
 * depends on and can be renamed or hidden, but never deleted.
 */
final class NavigationItem extends Model
{
    public const MENUS = ['main' => 'Main menu', 'footer' => 'Footer'];

    protected $fillable = ['menu', 'parent_id', 'label', 'route_name', 'url', 'is_enabled', 'is_system', 'sort_order'];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean', 'is_system' => 'boolean'];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function href(): string
    {
        if ($this->route_name && Route::has($this->route_name)) {
            return route($this->route_name);
        }

        return $this->url ?: '#';
    }
}
