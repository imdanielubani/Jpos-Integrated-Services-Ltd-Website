<?php

declare(strict_types=1);

namespace App\Content;

use App\Models\Brand;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

final class BrandRepository extends ContentRepository
{
    protected function source(): string
    {
        return 'brands';
    }

    protected function fetch(): array
    {
        return Brand::published()
            ->orderBy('sort_order')->orderBy('name')
            ->get()
            ->map(fn (Brand $brand): array => $brand->toContent())
            ->all();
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
