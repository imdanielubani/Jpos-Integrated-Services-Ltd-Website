<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\FlushesContentCache;
use App\Models\Concerns\HasPublication;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Post extends Model
{
    use FlushesContentCache;
    use HasFactory;
    use HasPublication;
    use SoftDeletes;

    public static function contentSources(): array
    {
        return ['posts'];
    }

    protected $fillable = [
        'slug', 'title', 'excerpt', 'category', 'status', 'published_at', 'reading_minutes', 'image', 'image_alt', 'body',
    ];

    protected function casts(): array
    {
        return ['published_at' => 'immutable_date', 'body' => 'array', 'reading_minutes' => 'integer'];
    }

    /** Published, with a publication date that has arrived. */
    public function scopeLive(Builder $query): Builder
    {
        return $query->published()->whereNotNull('published_at')->whereDate('published_at', '<=', now());
    }

    public function toContent(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'category' => $this->category,
            'published_at' => $this->published_at?->format('Y-m-d'),
            'reading_minutes' => $this->reading_minutes,
            'image' => $this->image,
            'image_alt' => $this->image_alt,
            'body' => $this->body ?? [],
        ];
    }
}
