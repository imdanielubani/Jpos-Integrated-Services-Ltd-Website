<?php

declare(strict_types=1);

namespace App\Content;

use Illuminate\Support\Facades\Validator;

/**
 * A validated property filter taken from the query string.
 */
final readonly class PropertyFilter
{
    public const SORTS = [
        'latest' => 'Latest',
        'price-asc' => 'Price: low to high',
        'price-desc' => 'Price: high to low',
    ];

    public function __construct(
        public ?string $type = null,
        public ?string $location = null,
        public ?int $bedrooms = null,
        public string $sort = 'latest',
    ) {}

    /**
     * @param  array<string, mixed>  $query
     */
    public static function fromQuery(array $query): self
    {
        $query = array_filter(
            array_intersect_key($query, array_flip(['type', 'location', 'bedrooms', 'sort'])),
            fn (mixed $value): bool => $value !== null && $value !== '',
        );

        $validator = Validator::make($query, [
            'type' => ['string', 'in:'.implode(',', array_keys(PropertyRepository::TYPES))],
            'location' => ['string', 'in:'.implode(',', array_keys(config('jpos.locations')))],
            'bedrooms' => ['integer', 'min:1', 'max:10'],
            'sort' => ['string', 'in:'.implode(',', array_keys(self::SORTS))],
        ]);

        $valid = array_diff_key($query, $validator->errors()->toArray());

        return new self(
            type: $valid['type'] ?? null,
            location: $valid['location'] ?? null,
            bedrooms: isset($valid['bedrooms']) ? (int) $valid['bedrooms'] : null,
            sort: $valid['sort'] ?? 'latest',
        );
    }

    public function isFiltered(): bool
    {
        return $this->type !== null || $this->location !== null || $this->bedrooms !== null;
    }
}
