<?php

declare(strict_types=1);

namespace App\Mail;

use App\Console\Commands\EmailBannersCommand;
use App\Models\EmailTemplate;
use Illuminate\Mail\Message;

/**
 * Colours and pictures for the email layout. Colours come from
 * Settings → Email delivery; text colours are chosen to stay readable on
 * whatever background is picked. Pictures are attached to the email itself
 * when sending, so they show even before the reader allows remote images.
 */
final class EmailTheme
{
    public function __construct(private readonly ?Message $message = null) {}

    public function background(): string
    {
        return self::colour('background', '#f3efe7');
    }

    public function accent(): string
    {
        return self::colour('accent', '#c9a25a');
    }

    public function footer(): string
    {
        return self::colour('footer', '#12171c');
    }

    /** Readable text on the given background: near black or near white. */
    public static function textOn(string $hex): string
    {
        return self::luminance($hex) > 0.45 ? '#12171c' : '#ffffff';
    }

    /** Softer text on the given background, for small print. */
    public static function mutedOn(string $hex): string
    {
        return self::luminance($hex) > 0.45 ? '#5b6168' : '#d9dcdf';
    }

    /**
     * On a light page the dark logo sits on its own white card, so it stays
     * readable when a phone shows the email in dark mode. A dark page keeps
     * the light logo, which reads in both modes.
     */
    public function logo(): string
    {
        return $this->picture('images/email/'.($this->logoOnCard() ? 'logo-badge.png' : 'logo-on-dark.png'));
    }

    public function logoOnCard(): bool
    {
        return self::luminance($this->background()) > 0.45;
    }

    public function banner(EmailTemplate $template): ?string
    {
        $key = $template->banner ?: $template->key;

        return is_file(public_path("images/email/banners/{$key}.jpg")) ? $this->picture("images/email/banners/{$key}.jpg") : null;
    }

    public function bannerAlt(EmailTemplate $template): string
    {
        return EmailBannersCommand::altText($template->banner ?: $template->key);
    }

    /** Attached to the email when sending; a normal link in the dashboard preview. */
    private function picture(string $path): string
    {
        return $this->message ? $this->message->embed(public_path($path)) : asset($path);
    }

    private static function colour(string $name, string $default): string
    {
        $value = (string) config("jpos.mail.color_{$name}");

        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) ? strtolower($value) : $default;
    }

    private static function luminance(string $hex): float
    {
        $channel = function (string $pair): float {
            $c = hexdec($pair) / 255;

            return $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        };
        $hex = ltrim($hex, '#');

        return 0.2126 * $channel(substr($hex, 0, 2)) + 0.7152 * $channel(substr($hex, 2, 2)) + 0.0722 * $channel(substr($hex, 4, 2));
    }
}
