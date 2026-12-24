<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A website setting stored as JSON under a dotted key that mirrors
 * config('jpos.*'), for example "contact.phone_primary".
 */
final class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return ['value' => 'json'];
    }
}
