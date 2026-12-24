<?php

declare(strict_types=1);

namespace App\Content;

use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

final class BrandRepository extends ContentRepository
{
    protected function source(): string
    {
        return 'brands';
    }

    /**
     * @return Collection<string, Collection<int, Fluent>>
     */
    public function byCategory(): Collection
    {
        return $this->all()->groupBy('category');
    }

    protected function relatedness(Fluent $record, Fluent $other): int
    {
        return $record->category === $other->category ? 1 : 0;
    }
}
