<?php

declare(strict_types=1);

namespace App\Booking;

use Carbon\CarbonImmutable;
use Illuminate\Support\Fluent;
use InvalidArgumentException;

/**
 * Price of a stay in one apartment.
 *
 * Stays of 30 nights or more are charged at the monthly rate per night,
 * stays of 7 to 29 nights at the weekly rate per night, shorter stays at
 * the nightly rate. A cleaning fee is added once. The caution deposit is
 * refundable and shown separately from the total. Mirrored in
 * resources/js/stay-quote.js for the live estimate on the page.
 */
final readonly class StayQuote
{
    public const WEEK = 7;

    public const MONTH = 30;

    private function __construct(
        public int $nights,
        public string $band,
        public float $nightlyRate,
        public float $accommodation,
        public float $cleaningFee,
        public float $total,
        public float $cautionDeposit,
    ) {}

    public static function for(Fluent $apartment, CarbonImmutable $checkin, CarbonImmutable $checkout): ?self
    {
        $rates = $apartment->rates ?? [];

        if (empty($rates['nightly'])) {
            return null; // rates on request
        }

        $nights = (int) $checkin->diffInDays($checkout);

        if ($nights < 1) {
            throw new InvalidArgumentException('A stay must be at least one night.');
        }

        [$band, $perNight] = match (true) {
            $nights >= self::MONTH && ! empty($rates['monthly']) => ['monthly', $rates['monthly'] / self::MONTH],
            $nights >= self::WEEK && ! empty($rates['weekly']) => ['weekly', $rates['weekly'] / self::WEEK],
            default => ['nightly', (float) $rates['nightly']],
        };

        $accommodation = round($perNight * $nights);
        $cleaning = (float) ($rates['cleaning_fee'] ?? 0);

        return new self(
            nights: $nights,
            band: $band,
            nightlyRate: round($perNight),
            accommodation: $accommodation,
            cleaningFee: $cleaning,
            total: $accommodation + $cleaning,
            cautionDeposit: (float) ($rates['caution_deposit'] ?? 0),
        );
    }
}
