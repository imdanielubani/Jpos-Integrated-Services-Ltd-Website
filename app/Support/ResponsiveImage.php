<?php

declare(strict_types=1);

namespace App\Support;

use InvalidArgumentException;

/**
 * Resolves an image stem such as "apartments/kitchen-gloss" to the responsive
 * WebP derivatives listed in that folder's manifest.json.
 */
final readonly class ResponsiveImage
{
    /**
     * @param  list<int>  $widths
     */
    private function __construct(
        public string $stem,
        public int $width,
        public int $height,
        public array $widths,
    ) {}

    public static function make(string $stem): self
    {
        $folder = dirname($stem);
        $name = basename($stem);
        $entry = self::manifest($folder)[$name] ?? null;

        if ($entry === null) {
            throw new InvalidArgumentException("Image [{$stem}] is not listed in images/{$folder}/manifest.json.");
        }

        return new self($stem, (int) $entry['w'], (int) $entry['h'], array_map('intval', $entry['sizes']));
    }

    public function url(?int $width = null): string
    {
        $width ??= $this->defaultWidth();

        return asset("images/{$this->stem}-{$width}.webp");
    }

    public function srcset(): string
    {
        return collect($this->widths)
            ->map(fn (int $width): string => $this->url($width)." {$width}w")
            ->implode(', ');
    }

    /** A mid-sized derivative used as the fallback src. */
    public function defaultWidth(): int
    {
        return $this->widths[min(1, count($this->widths) - 1)];
    }

    /** Height for the default derivative, keeping the original aspect ratio. */
    public function heightFor(int $width): int
    {
        return (int) round($this->height * $width / $this->width);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private static function manifest(string $folder): array
    {
        static $cache = [];

        if (! isset($cache[$folder])) {
            $path = public_path("images/{$folder}/manifest.json");
            $cache[$folder] = is_file($path) ? (json_decode((string) file_get_contents($path), true) ?: []) : [];
        }

        return $cache[$folder];
    }
}
