<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\FlushesContentCache;
use Illuminate\Database\Eloquent\Model;

final class Faq extends Model
{
    use FlushesContentCache;

    public static function contentSources(): array
    {
        return ['faqs'];
    }

    protected $fillable = ['topic', 'question', 'answer', 'is_published', 'sort_order'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function toContent(): array
    {
        return ['id' => $this->id, 'topic' => $this->topic, 'question' => $this->question, 'answer' => $this->answer];
    }
}
