<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Draft, published and archived states shared by public content. Only
 * published records ever reach the public website.
 */
trait HasPublication
{
    public const STATUSES = [
        'draft' => 'Draft',
        'published' => 'Published',
        'archived' => 'Archived',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('status'), 'published');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }
}
