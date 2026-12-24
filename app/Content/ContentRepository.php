<?php

declare(strict_types=1);

namespace App\Content;

use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

/**
 * Read-only access to published website content.
 *
 * Each repository reads its published records from the database and hands
 * them to views as plain records, cached until an administrator changes
 * them (see ContentCache). Unpublished records never leave the database.
 */
abstract class ContentRepository
{
    /** @var Collection<int, Fluent>|null */
    private ?Collection $records = null;

    /** The ContentCache version the loaded records belong to; null for fixed records. */
    private ?int $loadedVersion = null;

    /** Cache name for this content, also used by FlushesContentCache. */
    abstract protected function source(): string;

    /**
     * The published records, already shaped for the public views.
     *
     * @return list<array<string, mixed>>
     */
    abstract protected function fetch(): array;

    /**
     * @return Collection<int, Fluent>
     */
    public function all(): Collection
    {
        $fixed = $this->records !== null && $this->loadedVersion === null;
        if (! $fixed && ($this->records === null || $this->loadedVersion !== ContentCache::version())) {
            $this->records = $this->load();
            $this->loadedVersion = ContentCache::version();
        }

        return $this->records;
    }

    /**
     * A copy of this repository serving the given rows instead of the
     * database. Used by tests and previews; the original is left unchanged.
     *
     * @param  list<array<string, mixed>>  $rows
     */
    public function withRecords(array $rows): static
    {
        $copy = clone $this;
        $copy->records = collect($rows)->map(fn (array $row): Fluent => new Fluent($row))->values();
        $copy->loadedVersion = null;

        return $copy;
    }

    public function find(string $slug): ?Fluent
    {
        return $this->all()->first(fn (Fluent $record): bool => $record->slug === $slug);
    }

    public function findOrFail(string $slug): Fluent
    {
        $record = $this->find($slug);

        abort_if($record === null, 404);

        return $record;
    }

    /**
     * @return Collection<int, Fluent>
     */
    public function featured(int $limit = 3): Collection
    {
        return $this->all()
            ->filter(fn (Fluent $record): bool => (bool) $record->featured)
            ->take($limit)
            ->values();
    }

    /**
     * Records related to the given one, excluding itself.
     *
     * @return Collection<int, Fluent>
     */
    public function related(Fluent $record, int $limit = 3): Collection
    {
        return $this->all()
            ->reject(fn (Fluent $other): bool => $other->slug === $record->slug)
            ->sortByDesc(fn (Fluent $other): int => $this->relatedness($record, $other))
            ->take($limit)
            ->values();
    }

    /** Higher scores are shown first in related listings. */
    protected function relatedness(Fluent $record, Fluent $other): int
    {
        return 0;
    }

    /**
     * @return Collection<int, Fluent>
     */
    private function load(): Collection
    {
        return collect(ContentCache::remember($this->source(), fn (): array => $this->fetch()))
            ->map(fn (array $row): Fluent => new Fluent($row))
            ->values();
    }
}
