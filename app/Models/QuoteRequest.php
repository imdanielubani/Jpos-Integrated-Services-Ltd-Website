<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Reference;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class QuoteRequest extends Model
{
    use HasFactory;

    public const STATUSES = [
        'new' => 'New',
        'in_review' => 'In review',
        'quoted' => 'Quote sent',
        'won' => 'Won',
        'lost' => 'Lost',
        'closed' => 'Closed',
    ];

    protected $fillable = [
        'lead_id', 'reference', 'business_name', 'contact_name', 'email', 'phone', 'business_type',
        'delivery_location', 'notes', 'status', 'handled_by',
    ];

    protected static function booted(): void
    {
        self::creating(function (QuoteRequest $quote): void {
            $quote->reference ??= Reference::make('JQ');
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuoteRequestItem::class);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
