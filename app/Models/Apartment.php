<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\FlushesContentCache;
use App\Models\Concerns\HasPublication;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Apartment extends Model
{
    use FlushesContentCache;
    use HasFactory;
    use HasPublication;
    use SoftDeletes;

    public static function contentSources(): array
    {
        return ['apartments'];
    }

    protected $fillable = [
        'slug', 'name', 'status', 'featured', 'verified', 'city_key', 'city', 'area', 'summary',
        'description', 'bedrooms', 'bathrooms', 'max_guests', 'key_amenity', 'amenities', 'house_rules',
        'currency', 'nightly_rate', 'weekly_rate', 'monthly_rate', 'cleaning_fee', 'caution_deposit',
        'latitude', 'longitude', 'video_url', 'whatsapp_message', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'verified' => 'boolean',
            'description' => 'array',
            'amenities' => 'array',
            'house_rules' => 'array',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
            'max_guests' => 'integer',
            'nightly_rate' => 'integer',
            'weekly_rate' => 'integer',
            'monthly_rate' => 'integer',
            'cleaning_fee' => 'integer',
            'caution_deposit' => 'integer',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(ApartmentImage::class)->orderBy('sort_order');
    }

    public function blockedDates(): HasMany
    {
        return $this->hasMany(ApartmentBlockedDate::class)->orderBy('starts_on');
    }

    public function bookingEnquiries(): HasMany
    {
        return $this->hasMany(BookingEnquiry::class);
    }

    /** The record shape the public views were built on. */
    public function toContent(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'verified' => $this->verified,
            'featured' => $this->featured,
            'name' => $this->name,
            'city_key' => $this->city_key,
            'city' => $this->city,
            'area' => $this->area ?: $this->city,
            'summary' => $this->summary,
            'description' => $this->description ?? [],
            'bedrooms' => $this->bedrooms,
            'bathrooms' => $this->bathrooms,
            'max_guests' => $this->max_guests,
            'key_amenity' => $this->key_amenity,
            'amenities' => $this->amenities ?? [],
            'house_rules' => $this->house_rules ?? [],
            'rates' => array_filter([
                'nightly' => $this->nightly_rate,
                'weekly' => $this->weekly_rate,
                'monthly' => $this->monthly_rate,
                'cleaning_fee' => $this->cleaning_fee,
                'caution_deposit' => $this->caution_deposit,
            ], fn ($value): bool => $value !== null),
            'currency' => $this->currency,
            'unavailable' => $this->blockedDates
                ->map(fn (ApartmentBlockedDate $range): array => [
                    'from' => $range->starts_on->format('Y-m-d'),
                    'to' => $range->ends_on->format('Y-m-d'),
                ])->all(),
            'photos' => $this->images
                ->map(fn (ApartmentImage $image): array => ['src' => $image->src, 'alt' => $image->alt])->all(),
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'video_url' => $this->video_url,
            'whatsapp_message' => $this->whatsapp_message,
        ];
    }
}
