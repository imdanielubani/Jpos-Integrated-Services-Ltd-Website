<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Builds wa.me links with a pre-filled greeting that names the page the
 * visitor is on, so the team knows the context of every enquiry.
 */
final class WhatsApp
{
    public static function link(string $page, ?string $message = null): string
    {
        $number = preg_replace('/\D+/', '', (string) config('jpos.whatsapp.number'));
        $text = $message ?? str_replace(':page', $page, (string) config('jpos.whatsapp.greeting'));

        return "https://wa.me/{$number}?text=".rawurlencode($text);
    }
}
