<?php

declare(strict_types=1);

namespace App\Branding;

/** WCAG 2 contrast ratios, matching resources/js/admin/contrast.js. */
final class Contrast
{
    public static function luminance(string $hex): ?float
    {
        $value = ltrim($hex, '#');
        if (! preg_match('/^[0-9a-fA-F]{6}$/', $value)) {
            return null;
        }
        [$r, $g, $b] = array_map(function (int $i) use ($value): float {
            $c = hexdec(substr($value, $i, 2)) / 255;

            return $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        }, [0, 2, 4]);

        return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
    }

    public static function ratio(string $foreground, string $background): ?float
    {
        $a = self::luminance($foreground);
        $b = self::luminance($background);
        if ($a === null || $b === null) {
            return null;
        }
        [$light, $dark] = $a > $b ? [$a, $b] : [$b, $a];

        return round(($light + 0.05) / ($dark + 0.05), 2);
    }
}
