<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Media;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

/**
 * Resolves an image to its responsive WebP derivatives. A stem such as
 * "apartments/kitchen-gloss" is a bundled image listed in that folder's
 * manifest.json; "media/12" is an upload from the media library.
 */
final readonly class ResponsiveImage
{
    /**
     * @param  list<int>  $widths
     * @param  array<int, string>  $urls  width => URL, for media library images
     */
    private function __construct(
        public string $stem,
        public int $width,
        public int $height,
        public array $widths,
        private array $urls = [],
    ) {}

    public static function make(string $stem): self
    {
        if (preg_match('#^media/(\d+)$#', $stem, $match)) {
            return self::fromMedia($stem, (int) $match[1]);
        }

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

        if ($this->urls !== []) {
            return $this->urls[$width] ?? $this->urls[$this->defaultWidth()];
        }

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

    private static function fromMedia(string $stem, int $id): self
    {
        static $cache = [];
        $media = $cache[$id] ??= Media::find($id);

        if ($media === null || ! $media->isImage() || empty($media->variants)) {
            throw new InvalidArgumentException("Image [{$stem}] is not in the media library.");
        }

        $urls = collect($media->variants)
            ->mapWithKeys(fn (string $path, string|int $width): array => [(int) $width => Storage::disk($media->disk)->url($path)])
            ->sortKeys()->all();

        return new self($stem, (int) $media->width, (int) $media->height, array_keys($urls), $urls);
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
