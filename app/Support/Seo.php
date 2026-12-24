<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Page metadata for the document head: title, description, canonical URL,
 * sharing image and structured data.
 */
final readonly class Seo
{
    /**
     * @param  list<array<string, mixed>>  $schema  JSON-LD objects for this page
     */
    public function __construct(
        public string $title,
        public string $description,
        public ?string $canonical = null,
        public ?string $image = null,
        public string $type = 'website',
        public bool $index = true,
        public array $schema = [],
    ) {}

    public function fullTitle(): string
    {
        $brand = config('jpos.short_name');

        return str_contains($this->title, $brand) ? $this->title : "{$this->title} | {$brand}";
    }

    public function canonicalUrl(): string
    {
        return $this->canonical ?? url()->current();
    }

    public function imageUrl(): string
    {
        return $this->image ?? asset('images/branding/og-default.jpg');
    }

    /**
     * @param  list<array<string, mixed>>  $schema
     */
    public function withSchema(array $schema): self
    {
        return new self($this->title, $this->description, $this->canonical, $this->image, $this->type, $this->index, [...$this->schema, ...$schema]);
    }
}
