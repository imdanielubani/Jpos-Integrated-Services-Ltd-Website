<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class EmailTemplate extends Model
{
    public const AUDIENCES = ['team' => 'Jpos team', 'customer' => 'Customer', 'account' => 'Administrator account'];

    protected $fillable = [
        'key', 'name', 'audience', 'subject', 'heading', 'intro', 'body', 'button_label', 'button_url',
        'footer', 'banner', 'variables', 'is_enabled', 'updated_by',
    ];

    protected function casts(): array
    {
        return ['variables' => 'array', 'is_enabled' => 'boolean'];
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
