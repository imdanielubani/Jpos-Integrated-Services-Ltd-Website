<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Reference;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A visitor tapped Book on WhatsApp. This records interest only: a stay is
 * confirmed by the team on WhatsApp and recorded here by hand.
 */
final class BookingEnquiry extends Model
{
    use HasFactory;

    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'awaiting_response' => 'Awaiting response',
        'confirmed' => 'Confirmed',
        'cancelled' => 'Cancelled',
        'closed' => 'Closed',
    ];

    protected $fillable = [
        'reference', 'apartment_id', 'apartment_name', 'checkin', 'checkout', 'nights', 'guests', 'estimate',
        'customer_name', 'customer_phone', 'status', 'source_page', 'whatsapp_opened_at', 'outcome_note', 'assigned_to',
    ];

    protected function casts(): array
    {
        return [
            'checkin' => 'immutable_date',
            'checkout' => 'immutable_date',
            'whatsapp_opened_at' => 'datetime',
            'nights' => 'integer',
            'guests' => 'integer',
            'estimate' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        self::creating(function (BookingEnquiry $enquiry): void {
            $enquiry->reference ??= Reference::make('JB');
        });
    }

    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class)->withTrashed();
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
