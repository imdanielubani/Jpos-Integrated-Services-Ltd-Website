<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A snapshot of a settings group taken whenever it is published, so an
 * earlier version can be restored.
 */
final class SettingRevision extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['group', 'values', 'label', 'user_id'];

    protected function casts(): array
    {
        return ['values' => 'array'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
