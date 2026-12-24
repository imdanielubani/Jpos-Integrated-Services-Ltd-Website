<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\FlushesContentCache;
use App\Models\Concerns\HasPublication;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Property extends Model
{
    use FlushesContentCache;
    use HasFactory;
    use HasPublication;
    use SoftDeletes;

    public static function contentSources(): array
    {
        return ['properties'];
    }

    protected $fillable = [
        'slug', 'title', 'type', 'status', 'featured', 'verified', 'city_key', 'city', 'area', 'summary',
        'description', 'price', 'currency', 'price_period', 'bedrooms', 'bathrooms', 'size_sqm', 'features',
        'title_document', 'latitude', 'longitude', 'floor_plan', 'brochure', 'listed_at', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'verified' => 'boolean',
            'description' => 'array',
            'features' => 'array',
            'price' => 'integer',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
            'size_sqm' => 'integer',
            'latitude' => 'float',
            'longitude' => 'float',
            'listed_at' => 'immutable_date',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order');
    }

    public function toContent(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'verified' => $this->verified,
            'featured' => $this->featured,
            'type' => $this->type,
            'title' => $this->title,
            'city_key' => $this->city_key,
            'city' => $this->city,
            'area' => $this->area,
            'summary' => $this->summary,
            'description' => $this->description ?? [],
            'price' => $this->price,
            'currency' => $this->currency,
            'price_period' => $this->price_period,
            'bedrooms' => $this->bedrooms,
            'bathrooms' => $this->bathrooms,
            'size_sqm' => $this->size_sqm,
            'features' => $this->features ?? [],
            'title_document' => $this->title_document,
            'floor_plan' => $this->floor_plan,
            'brochure' => $this->brochure,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'listed_at' => $this->listed_at?->format('Y-m-d'),
            'photos' => $this->images
                ->map(fn (PropertyImage $image): array => ['src' => $image->src, 'alt' => $image->alt])->all(),
        ];
    }
}
