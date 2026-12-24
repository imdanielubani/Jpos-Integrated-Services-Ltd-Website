<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Cookie;

/**
 * Age confirmation for the spirits division.
 *
 * This is a self-declaration gate required for responsible marketing of
 * alcohol, not an identity check. Trade accounts are verified separately.
 */
final class AgeGate
{
    public static function cookieName(): string
    {
        return (string) config('jpos.spirits.age_cookie');
    }

    public static function passed(Request $request): bool
    {
        return $request->cookie(self::cookieName()) === '1';
    }

    public static function cookie(): Cookie
    {
        return cookie(
            name: self::cookieName(),
            value: '1',
            minutes: (int) config('jpos.spirits.age_cookie_days') * 24 * 60,
            httpOnly: false,
            sameSite: 'lax',
        );
    }

    /**
     * Only same-site relative paths are accepted as a return address.
     */
    public static function safeRedirect(?string $target, string $fallback): string
    {
        // Browsers drop tabs and line breaks from addresses, so /<tab>/site would become
        // //site and leave the website. Control characters, spaces and hosts are refused.
        if ($target === null || ! str_starts_with($target, '/') || str_starts_with($target, '//') || str_contains($target, '\\')
            || preg_match('/[\x00-\x20\x7f]/', $target) || parse_url($target, PHP_URL_HOST) !== null) {
            return $fallback;
        }

        return $target;
    }
}
