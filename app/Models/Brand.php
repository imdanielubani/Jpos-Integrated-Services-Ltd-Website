<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\FlushesContentCache;
use App\Models\Concerns\HasPublication;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Brand extends Model
{
    use FlushesContentCache;
    use HasFactory;
    use HasPublication;
    use SoftDeletes;

    public static function contentSources(): array
    {
        return ['brands'];
    }

    protected $fillable = [
        'slug', 'name', 'status', 'featured', 'house', 'category', 'style', 'abv', 'sizes', 'origin', 'story',
        'tasting_notes', 'serving', 'awards', 'trade_use', 'image', 'spec_sheet', 'source', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'abv' => 'float',
            'sizes' => 'array',
            'serving' => 'array',
            'awards' => 'array',
        ];
    }

    public function toContent(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'image' => $this->image,
            'name' => $this->name,
            'house' => $this->house,
            'category' => $this->category,
            'style' => $this->style,
            'abv' => $this->abv,
            'sizes' => $this->sizes ?? [],
            'origin' => $this->origin,
            'story' => $this->story,
            'tasting_notes' => $this->tasting_notes,
            'serving' => $this->serving ?? [],
            'awards' => $this->awards ?? [],
            'trade_use' => $this->trade_use,
            'spec_sheet' => $this->spec_sheet,
            'featured' => $this->featured,
            'sort_order' => $this->sort_order,
            'source' => $this->source,
        ];
    }
}
