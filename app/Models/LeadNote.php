<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Internal notes and communication history. Never shown to visitors.
 */
final class LeadNote extends Model
{
    public const KINDS = [
        'note' => 'Note',
        'call' => 'Phone call',
        'email' => 'Email',
        'whatsapp' => 'WhatsApp',
        'status' => 'Status change',
    ];

    protected $fillable = ['lead_id', 'user_id', 'kind', 'body'];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
