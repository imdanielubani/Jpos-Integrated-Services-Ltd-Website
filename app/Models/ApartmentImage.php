<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\FlushesContentCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class ApartmentImage extends Model
{
    use FlushesContentCache;

    public static function contentSources(): array
    {
        return ['apartments'];
    }

    protected $fillable = ['apartment_id', 'src', 'alt', 'sort_order'];

    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class);
    }
}
