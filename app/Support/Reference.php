<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Short references people can read out on the phone, for example
 * JL-27B4KQ. Letters and digits that look alike (0, O, 1, I, L) are left out.
 */
final class Reference
{
    private const ALPHABET = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';

    public static function make(string $prefix, int $length = 6): string
    {
        $characters = '';
        for ($i = 0; $i < $length; $i++) {
            $characters .= self::ALPHABET[random_int(0, strlen(self::ALPHABET) - 1)];
        }

        return "{$prefix}-{$characters}";
    }
}
