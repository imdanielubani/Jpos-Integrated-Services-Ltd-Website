<?php

declare(strict_types=1);

namespace App\Support;

use NumberFormatter;

/**
 * Formats naira amounts for display, e.g. ₦165,000.
 */
final class Money
{
    public static function naira(int|float $amount): string
    {
        static $formatter = null;
        $formatter ??= tap(new NumberFormatter('en_NG', NumberFormatter::CURRENCY), function (NumberFormatter $f): void {
            $f->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, 0);
        });

        return (string) $formatter->formatCurrency($amount, 'NGN');
    }

    /** Compact form for large property prices, e.g. ₦85m or ₦1.2bn. */
    public static function compact(int|float $amount): string
    {
        return match (true) {
            $amount >= 1_000_000_000 => '₦'.rtrim(rtrim(number_format($amount / 1_000_000_000, 2), '0'), '.').'bn',
            $amount >= 1_000_000 => '₦'.rtrim(rtrim(number_format($amount / 1_000_000, 1), '0'), '.').'m',
            default => self::naira($amount),
        };
    }
}
