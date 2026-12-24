<?php

declare(strict_types=1);

namespace App\Content;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;

/**
 * A validated apartment search taken from the query string.
 *
 * Invalid values are discarded (and reported) instead of failing the
 * request, so the listing page always renders.
 */
final readonly class ApartmentSearch
{
    public function __construct(
        public ?string $location = null,
        public ?CarbonImmutable $checkin = null,
        public ?CarbonImmutable $checkout = null,
        public ?int $guests = null,
        public ?int $bedrooms = null,
        public ?string $sort = null,
        public MessageBag $errors = new MessageBag,
    ) {}

    /** Supported listing orders, keyed as they appear in the query string. */
    public const SORTS = [
        'recommended' => 'Recommended',
        'price-asc' => 'Price, lowest first',
        'price-desc' => 'Price, highest first',
    ];

    /**
     * @param  array<string, mixed>  $query
     */
    public static function fromQuery(array $query): self
    {
        $query = array_filter(
            array_intersect_key($query, array_flip(['location', 'checkin', 'checkout', 'guests', 'bedrooms', 'sort'])),
            fn (mixed $value): bool => $value !== null && $value !== '',
        );

        $validator = Validator::make($query, [
            'location' => ['string', 'in:'.implode(',', array_keys(config('jpos.locations')))],
            'checkin' => ['date_format:Y-m-d', 'after_or_equal:today'],
            'checkout' => ['date_format:Y-m-d', 'after:checkin'],
            'guests' => ['integer', 'min:1', 'max:'.config('jpos.apartments.max_guests')],
            'bedrooms' => ['integer', 'min:1', 'max:6'],
            'sort' => ['string', 'in:'.implode(',', array_keys(self::SORTS))],
        ], [
            'checkin.after_or_equal' => 'Arrival cannot be in the past.',
            'checkout.after' => 'Departure must be after arrival.',
            'location.in' => 'Please choose one of our locations.',
        ]);

        $errors = $validator->errors();
        $valid = array_diff_key($query, $errors->toArray());

        // A check-out date is meaningless without a valid check-in date.
        if (! isset($valid['checkin'])) {
            unset($valid['checkout']);
        }

        return new self(
            location: $valid['location'] ?? null,
            checkin: isset($valid['checkin']) ? CarbonImmutable::createFromFormat('Y-m-d', $valid['checkin'])->startOfDay() : null,
            checkout: isset($valid['checkout']) ? CarbonImmutable::createFromFormat('Y-m-d', $valid['checkout'])->startOfDay() : null,
            guests: isset($valid['guests']) ? (int) $valid['guests'] : null,
            bedrooms: isset($valid['bedrooms']) ? (int) $valid['bedrooms'] : null,
            sort: isset($valid['sort']) && $valid['sort'] !== 'recommended' ? $valid['sort'] : null,
            errors: $errors,
        );
    }

    public function nights(): ?int
    {
        if ($this->checkin === null || $this->checkout === null) {
            return null;
        }

        return (int) $this->checkin->diffInDays($this->checkout);
    }

    public function isFiltered(): bool
    {
        return $this->location !== null || $this->guests !== null || $this->bedrooms !== null || $this->checkin !== null;
    }

    /**
     * The current query with some parameters replaced or removed (null).
     *
     * @param  array<string, string|int|null>  $changes
     * @return array<string, string|int>
     */
    public function with(array $changes): array
    {
        return array_filter([...$this->toQuery(), ...$changes], fn (mixed $value): bool => $value !== null);
    }

    /**
     * Query parameters to carry the search into detail and booking pages.
     *
     * @return array<string, string|int>
     */
    public function toQuery(): array
    {
        return array_filter([
            'location' => $this->location,
            'checkin' => $this->checkin?->format('Y-m-d'),
            'checkout' => $this->checkout?->format('Y-m-d'),
            'guests' => $this->guests,
            'bedrooms' => $this->bedrooms,
            'sort' => $this->sort,
        ], fn (mixed $value): bool => $value !== null);
    }
}
