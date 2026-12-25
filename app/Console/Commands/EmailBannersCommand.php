<?php

declare(strict_types=1);

namespace App\Console\Commands;

use GdImage;
use Illuminate\Console\Command;
use RuntimeException;

/**
 * Builds the picture banner at the top of each email, and the small email
 * logos, from the website's own photographs. The results are saved in
 * public/images/email, so the server never needs the fonts or this command.
 */
final class EmailBannersCommand extends Command
{
    protected $signature = 'jpos:email-banners
        {--serif= : TrueType font for the headline (defaults to Georgia where installed)}
        {--sans= : TrueType font for the small label (defaults to Arial Bold where installed)}';

    protected $description = 'Build the email banners and logos from the website photographs';

    private const WIDTH = 1200;

    private const HEIGHT = 500;

    private const CREAM = [246, 242, 234];

    private const BRASS = [217, 180, 108];

    /** Division colours behind the words. */
    private const TINTS = [
        'apartments' => '1f3b34', 'spirits' => '3a2418', 'real_estate' => '1c2733', 'account' => '12171c',
    ];

    /**
     * One banner per email: picture, division, small label and the two headline lines.
     *
     * @var array<string, array{0: 'photo'|'bottle', 1: string, 2: string, 3: string, 4: string, 5: string}>
     */
    private const BANNERS = [
        'team_contact' => ['photo', 'apartments/living-room-grey-lounge-1800', 'account', 'Website contact', 'New', 'message'],
        'customer_contact' => ['photo', 'apartments/band-green-lounge-wide-1920', 'apartments', 'Jpos Integrated', 'Message', 'received'],
        'team_booking' => ['photo', 'apartments/bedroom-burgundy-suite-1800', 'apartments', 'Serviced apartments', 'Booking', 'request'],
        'team_quote' => ['photo', 'spirits/band-neft-pour-1920', 'spirits', 'Premium spirits', 'Quote', 'request'],
        'customer_quote' => ['bottle', 'spirits/padre-azul-anejo-640', 'spirits', 'Premium spirits', 'Request', 'received'],
        'team_distributor' => ['photo', 'spirits/band-teeling-bar-1920', 'spirits', 'Premium spirits', 'Distributor', 'application'],
        'customer_distributor' => ['bottle', 'spirits/neft-vodka-640', 'spirits', 'Premium spirits', 'Application', 'received'],
        'team_trade_account' => ['bottle', 'spirits/bd-xo-528', 'spirits', 'Trade accounts', 'Trade', 'account'],
        'customer_trade_account' => ['bottle', 'spirits/buen-amigo-960', 'spirits', 'Trade accounts', 'Account', 'requested'],
        'customer_trade_approved' => ['bottle', 'spirits/padre-azul-reposado-640', 'spirits', 'Trade accounts', 'Account', 'approved'],
        'customer_trade_rejected' => ['bottle', 'spirits/bd-vsop-595', 'spirits', 'Trade accounts', 'Application', 'update'],
        'team_property_enquiry' => ['photo', 'real-estate/for-sale-abuja-tower-1800', 'real_estate', 'Real estate', 'Property', 'enquiry'],
        'customer_property_enquiry' => ['photo', 'real-estate/band-aerial-neighbourhood-1920', 'real_estate', 'Real estate', 'Enquiry', 'received'],
        'team_property_submission' => ['photo', 'real-estate/land-estate-plots-1800', 'real_estate', 'Property owners', 'Owner', 'submission'],
        'customer_property_submission' => ['photo', 'real-estate/off-plan-modern-home-1800', 'real_estate', 'Property owners', 'Details', 'received'],
        'customer_reply' => ['photo', 'apartments/dining-nook-1800', 'account', 'Jpos Integrated', 'A reply', 'for you'],
        'account_invitation' => ['photo', 'apartments/upper-lounge-skylight-1800', 'account', 'Team dashboard', 'Join the', 'team'],
    ];

    private string $serif;

    private string $sans;

    public function handle(): int
    {
        $this->serif = $this->font('serif', ['C:/Windows/Fonts/georgia.ttf', '/usr/share/fonts/truetype/msttcorefonts/Georgia.ttf']);
        $this->sans = $this->font('sans', ['C:/Windows/Fonts/arialbd.ttf', '/usr/share/fonts/truetype/msttcorefonts/Arial_Bold.ttf']);

        $dir = public_path('images/email');
        if (! is_dir("{$dir}/banners")) {
            mkdir("{$dir}/banners", 0755, true);
        }

        foreach (self::BANNERS as $key => [$kind, $source, $division, $label, $first, $second]) {
            $canvas = $kind === 'photo' ? $this->photoBase($source, $division) : $this->bottleBase($source, $division);
            $this->words($canvas, $label, $first, $second);
            imagejpeg($canvas, "{$dir}/banners/{$key}.jpg", 82);
            $this->line("  {$key}.jpg");
        }

        foreach (['logo-on-light', 'logo-on-dark'] as $logo) {
            $this->smallLogo(public_path("images/branding/{$logo}.png"), "{$dir}/{$logo}.png");
        }

        $this->badge("{$dir}/logo-on-light.png", "{$dir}/logo-badge.png");

        $this->info('Built '.count(self::BANNERS).' banners, 2 logos and the logo badge in public/images/email.');

        return self::SUCCESS;
    }

    /** @return list<string> */
    public static function keys(): array
    {
        return array_keys(self::BANNERS);
    }

    public static function altText(string $key): string
    {
        $banner = self::BANNERS[$key] ?? null;

        return $banner ? "{$banner[3]}: {$banner[4]} {$banner[5]}" : '';
    }

    /** @param list<string> $candidates */
    private function font(string $option, array $candidates): string
    {
        $path = (string) ($this->option($option) ?: collect($candidates)->first(fn (string $f): bool => is_file($f)));
        if ($path === '' || ! is_file($path)) {
            throw new RuntimeException("No {$option} font found. Pass one with --{$option}=/path/to/font.ttf");
        }

        return $path;
    }

    private function photoBase(string $source, string $division): GdImage
    {
        $canvas = $this->cover($this->load($source));
        [$r, $g, $b] = $this->rgb(self::TINTS[$division]);

        // A slanted panel behind the words, echoing the reference layout.
        $panel = imagecolorallocatealpha($canvas, $r, $g, $b, 22);
        imagefilledpolygon($canvas, [0, 0, 760, 0, 600, self::HEIGHT, 0, self::HEIGHT], $panel);
        $edge = imagecolorallocatealpha($canvas, $r, $g, $b, 70);
        imagefilledpolygon($canvas, [760, 0, 800, 0, 640, self::HEIGHT, 600, self::HEIGHT], $edge);

        return $canvas;
    }

    private function bottleBase(string $source, string $division): GdImage
    {
        $canvas = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        [$r, $g, $b] = $this->rgb(self::TINTS[$division]);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, $r, $g, $b));

        // The lighter half: the division colour softened towards cream.
        $mix = fn (int $c, int $cream): int => (int) round($c + ($cream - $c) * 0.78);
        $light = imagecolorallocate($canvas, $mix($r, 246), $mix($g, 242), $mix($b, 234));
        imagefilledpolygon($canvas, [700, 0, self::WIDTH, 0, self::WIDTH, self::HEIGHT, 540, self::HEIGHT], $light);

        $bottle = $this->load($source);
        $height = 440;
        $width = (int) round(imagesx($bottle) * $height / imagesy($bottle));
        $x = 930 - intdiv($width, 2);
        $shadow = imagecolorallocatealpha($canvas, 0, 0, 0, 105);
        imagefilledellipse($canvas, 930, self::HEIGHT - 26, (int) ($width * 0.9), 26, $shadow);
        imagecopyresampled($canvas, $bottle, $x, self::HEIGHT - $height - 24, 0, 0, $width, $height, imagesx($bottle), imagesy($bottle));

        return $canvas;
    }

    private function words(GdImage $canvas, string $label, string $first, string $second): void
    {
        $cream = imagecolorallocate($canvas, ...self::CREAM);
        $brass = imagecolorallocate($canvas, ...self::BRASS);
        $left = 72;

        // Small spaced capitals above the headline.
        $x = $left;
        foreach (mb_str_split(mb_strtoupper($label)) as $char) {
            $box = imagettftext($canvas, 17, 0, $x, 150, $brass, $this->sans, $char);
            $x = $box[2] + 4;
        }

        // Shrink the headline until both lines stay inside the dark panel.
        $size = 66;
        $indent = fn (int $size): int => min((int) ($this->width($first, $size) * 0.35), 110);
        while ($size > 36 && max($left + $this->width($first, $size) + 70, $left + $indent($size) + $this->width($second, $size)) > 540) {
            $size -= 2;
        }

        $firstWidth = $this->width($first, $size);
        $firstBaseline = 250;
        imagettftext($canvas, $size, 0, $left, $firstBaseline, $cream, $this->serif, $first);

        // The slash after the first line, kept clear of the second.
        imagesetthickness($canvas, 7);
        $slashX = $left + $firstWidth + 24;
        imageline($canvas, $slashX, $firstBaseline + 6, $slashX + 28, $firstBaseline - (int) ($size * 0.95), $brass);
        imagesetthickness($canvas, 1);

        imagettftext($canvas, $size, 0, $left + $indent($size), $firstBaseline + (int) ($size * 1.45), $cream, $this->serif, $second);
    }

    private function width(string $text, int $size): int
    {
        $box = imagettfbbox($size, 0, $this->serif, $text);

        return $box[2] - $box[0];
    }

    /** Crops a photo to fill the banner without stretching it. */
    private function cover(GdImage $photo): GdImage
    {
        $canvas = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        $sw = imagesx($photo);
        $sh = imagesy($photo);
        $scale = max(self::WIDTH / $sw, self::HEIGHT / $sh);
        $cw = (int) round(self::WIDTH / $scale);
        $ch = (int) round(self::HEIGHT / $scale);
        imagecopyresampled($canvas, $photo, 0, 0, intdiv($sw - $cw, 2), intdiv($sh - $ch, 2), self::WIDTH, self::HEIGHT, $cw, $ch);

        return $canvas;
    }

    /**
     * A small copy of the logo with its solid background removed, edges
     * included, so it sits cleanly on whatever page colour is chosen.
     */
    private function smallLogo(string $source, string $target): void
    {
        $logo = imagecreatefrompng($source);
        $width = 360;
        $height = (int) round(imagesy($logo) * $width / imagesx($logo));
        $small = imagecreatetruecolor($width, $height);
        imagecopyresampled($small, $logo, 0, 0, 0, 0, $width, $height, imagesx($logo), imagesy($logo));

        $bg = $this->channels(imagecolorat($small, 0, 0));
        $distance = fn (array $c): float => sqrt(($c[0] - $bg[0]) ** 2 + ($c[1] - $bg[1]) ** 2 + ($c[2] - $bg[2]) ** 2);
        $furthest = 1.0;
        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $furthest = max($furthest, $distance($this->channels(imagecolorat($small, $x, $y))));
            }
        }

        $out = imagecreatetruecolor($width, $height);
        imagealphablending($out, false);
        imagesavealpha($out, true);
        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $c = $this->channels(imagecolorat($small, $x, $y));
                $alpha = min(1.0, $distance($c) / ($furthest * 0.85));
                // Undo the blend with the background to recover the ink colour.
                $ink = array_map(fn (int $i): int => (int) max(0, min(255, round($bg[$i] + ($c[$i] - $bg[$i]) / max($alpha, 0.01)))), [0, 1, 2]);
                imagesetpixel($out, $x, $y, imagecolorallocatealpha($out, $ink[0], $ink[1], $ink[2], (int) round(127 * (1 - $alpha))));
            }
        }
        imagepng($out, $target, 9);
    }

    /**
     * The dark logo on its own white rounded card. Phone mail apps in dark
     * mode darken the email's background but never the pictures, so a logo
     * with a solid card behind it stays readable in light and dark mode.
     */
    private function badge(string $source, string $target): void
    {
        $logo = imagecreatefrompng($source);
        [$padX, $padY, $radius, $scale] = [44, 30, 22, 4];
        $width = imagesx($logo) + 2 * $padX;
        $height = imagesy($logo) + 2 * $padY;

        // Draw the card four times larger, then shrink it, for smooth corners.
        $big = imagecreatetruecolor($width * $scale, $height * $scale);
        imagealphablending($big, false);
        imagesavealpha($big, true);
        imagefill($big, 0, 0, imagecolorallocatealpha($big, 0, 0, 0, 127));
        $white = imagecolorallocatealpha($big, 255, 255, 255, 0);
        $r = $radius * $scale;
        [$w, $h] = [$width * $scale, $height * $scale];
        imagefilledrectangle($big, $r, 0, $w - $r - 1, $h - 1, $white);
        imagefilledrectangle($big, 0, $r, $w - 1, $h - $r - 1, $white);
        foreach ([[$r, $r], [$w - $r - 1, $r], [$r, $h - $r - 1], [$w - $r - 1, $h - $r - 1]] as [$cx, $cy]) {
            imagefilledellipse($big, $cx, $cy, 2 * $r, 2 * $r, $white);
        }

        $card = imagecreatetruecolor($width, $height);
        imagealphablending($card, false);
        imagesavealpha($card, true);
        imagecopyresampled($card, $big, 0, 0, 0, 0, $width, $height, $w, $h);

        imagealphablending($card, true);
        imagecopy($card, $logo, $padX, $padY, 0, 0, imagesx($logo), imagesy($logo));
        imagepng($card, $target, 9);
    }

    /** @return array{int, int, int} */
    private function channels(int $colour): array
    {
        return [($colour >> 16) & 0xFF, ($colour >> 8) & 0xFF, $colour & 0xFF];
    }

    private function load(string $source): GdImage
    {
        $path = public_path("images/{$source}.webp");
        $image = is_file($path) ? imagecreatefromwebp($path) : false;
        if (! $image) {
            throw new RuntimeException("Missing picture images/{$source}.webp");
        }

        return $image;
    }

    /** @return array{int, int, int} */
    private function rgb(string $hex): array
    {
        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }
}
