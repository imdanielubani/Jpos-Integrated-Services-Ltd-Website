<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\FlushesContentCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class ApartmentBlockedDate extends Model
{
    use FlushesContentCache;

    public static function contentSources(): array
    {
        return ['apartments'];
    }

    protected $fillable = ['apartment_id', 'starts_on', 'ends_on', 'note'];

    protected function casts(): array
    {
        return ['starts_on' => 'immutable_date', 'ends_on' => 'immutable_date'];
    }

    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class);
    }
}
