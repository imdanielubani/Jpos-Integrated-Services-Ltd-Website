<?php

declare(strict_types=1);

namespace Tests\Unit\Booking;

use App\Booking\StayQuote;
use Carbon\CarbonImmutable;
use Illuminate\Support\Fluent;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class StayQuoteTest extends TestCase
{
    private function apartment(array $rates): Fluent
    {
        return new Fluent(['rates' => $rates]);
    }

    private function quote(array $rates, int $nights): ?StayQuote
    {
        $in = CarbonImmutable::parse('2027-03-01');

        return StayQuote::for($this->apartment($rates), $in, $in->addDays($nights));
    }

    private const RATES = ['nightly' => 100000, 'weekly' => 630000, 'monthly' => 2400000, 'cleaning_fee' => 15000, 'caution_deposit' => 50000];

    #[Test]
    public function short_stays_use_the_nightly_rate_plus_cleaning(): void
    {
        $q = $this->quote(self::RATES, 3);

        $this->assertSame('nightly', $q->band);
        $this->assertSame(300000.0, $q->accommodation);
        $this->assertSame(315000.0, $q->total);
        $this->assertSame(50000.0, $q->cautionDeposit);
    }

    #[Test]
    public function stays_of_a_week_or_more_use_the_weekly_rate(): void
    {
        $q = $this->quote(self::RATES, 10);

        $this->assertSame('weekly', $q->band);
        $this->assertSame(90000.0, $q->nightlyRate);
        $this->assertSame(900000.0, $q->accommodation);
    }

    #[Test]
    public function stays_of_thirty_nights_or_more_use_the_monthly_rate(): void
    {
        $q = $this->quote(self::RATES, 30);

        $this->assertSame('monthly', $q->band);
        $this->assertSame(2400000.0, $q->accommodation);
    }

    #[Test]
    public function apartments_without_rates_have_no_quote(): void
    {
        $this->assertNull($this->quote([], 3));
    }
}
