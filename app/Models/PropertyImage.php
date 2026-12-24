<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\FlushesContentCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class PropertyImage extends Model
{
    use FlushesContentCache;

    public static function contentSources(): array
    {
        return ['properties'];
    }

    protected $fillable = ['property_id', 'src', 'alt', 'sort_order'];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
