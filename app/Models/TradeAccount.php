<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class TradeAccount extends Model
{
    use HasFactory;

    public const STATUSES = ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'];

    protected $fillable = [
        'lead_id', 'business_name', 'contact_name', 'email', 'phone', 'business_type', 'city',
        'registration_number', 'licence_path', 'details', 'status', 'decided_by', 'decided_at', 'decision_note',
    ];

    protected function casts(): array
    {
        return ['details' => 'array', 'decided_at' => 'datetime'];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
