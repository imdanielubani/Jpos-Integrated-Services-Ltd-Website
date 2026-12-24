<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\FlushesContentCache;
use Illuminate\Database\Eloquent\Model;

/**
 * Only real reviews, published with the person's permission.
 */
final class Testimonial extends Model
{
    use FlushesContentCache;

    public static function contentSources(): array
    {
        return ['testimonials'];
    }

    protected $fillable = ['quote', 'name', 'context', 'source', 'is_published', 'consent_confirmed', 'sort_order'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'consent_confirmed' => 'boolean'];
    }

    public function toContent(): array
    {
        return [
            'id' => $this->id,
            'quote' => $this->quote,
            'name' => $this->name,
            'context' => $this->context,
            'source' => $this->source,
        ];
    }
}
