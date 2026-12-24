<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Reference;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * One enquiry from any form on the website, in a single inbox.
 */
final class Lead extends Model
{
    use HasFactory;

    public const DIVISIONS = [
        'apartments' => 'Serviced Apartments',
        'spirits' => 'Premium Spirits',
        'real_estate' => 'Real Estate',
        'general' => 'General',
    ];

    public const CATEGORIES = [
        'apartment_enquiry' => ['Apartment enquiry', 'apartments'],
        'trade_account' => ['Spirits trade account', 'spirits'],
        'distributor' => ['Spirits distribution', 'spirits'],
        'quote' => ['Spirits quotation', 'spirits'],
        'property_enquiry' => ['Property enquiry', 'real_estate'],
        'property_submission' => ['Property submission', 'real_estate'],
        'contact' => ['General contact', 'general'],
    ];

    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'qualified' => 'Qualified',
        'in_progress' => 'In progress',
        'converted' => 'Converted',
        'rejected' => 'Rejected',
        'closed' => 'Closed',
    ];

    protected $fillable = [
        'reference', 'division', 'category', 'status', 'name', 'email', 'phone', 'company', 'subject', 'message',
        'details', 'subject_record_type', 'subject_record_id', 'source_page', 'assigned_to', 'first_contacted_at', 'closed_at',
    ];

    protected function casts(): array
    {
        return ['details' => 'array', 'first_contacted_at' => 'datetime', 'closed_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        self::creating(function (Lead $lead): void {
            $lead->reference ??= Reference::make('JL');
            $lead->division ??= self::CATEGORIES[$lead->category][1] ?? 'general';
        });
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(LeadNote::class)->latest();
    }

    public function subjectRecord(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereNotIn('status', ['converted', 'rejected', 'closed']);
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category][0] ?? ucfirst(str_replace('_', ' ', $this->category));
    }

    public function divisionLabel(): string
    {
        return self::DIVISIONS[$this->division] ?? $this->division;
    }
}
