<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Reference;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class PropertySubmission extends Model
{
    use HasFactory;

    public const STATUSES = [
        'new' => 'New',
        'info_requested' => 'More information requested',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'converted' => 'Converted to listing',
    ];

    protected $fillable = [
        'lead_id', 'reference', 'owner_name', 'email', 'phone', 'relationship', 'listing_type', 'property_type',
        'location', 'asking_price', 'bedrooms', 'description', 'details', 'status', 'property_id',
        'decided_by', 'decided_at', 'decision_note',
    ];

    protected function casts(): array
    {
        return ['details' => 'array', 'decided_at' => 'datetime', 'asking_price' => 'integer', 'bedrooms' => 'integer'];
    }

    protected static function booted(): void
    {
        self::creating(function (PropertySubmission $submission): void {
            $submission->reference ??= Reference::make('JP');
        });
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class)->withTrashed();
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
