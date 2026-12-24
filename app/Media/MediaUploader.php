<?php

declare(strict_types=1);

namespace App\Media;

use App\Audit\Audit;
use App\Models\Media;
use App\Models\User;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Stores uploads in the media library. Images are decoded and re-encoded
 * as WebP in several widths, which also removes hidden metadata such as
 * camera details and GPS location; the uploaded file itself is not kept.
 * Documents (PDF) are stored under a random name.
 */
final class MediaUploader
{
    public const IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public const DOCUMENT_TYPES = ['application/pdf'];

    /** Widths generated for responsive images, as on the rest of the site. */
    public const WIDTHS = [480, 800, 1200, 1800];

    /** Largest stored width; bigger photos are scaled down. */
    private const MAX_WIDTH = 2560;

    /** Refuse images above this many pixels, to protect server memory. */
    private const MAX_PIXELS = 40_000_000;

    private const QUALITY = 82;

    private const DISK = 'public';

    public function store(UploadedFile $file, string $folder, ?string $alt, ?User $user): Media
    {
        $mime = (string) $file->getMimeType();
        $base = 'media/'.now()->format('Y/m').'/'.Str::lower((string) Str::ulid());

        $attributes = in_array($mime, self::IMAGE_TYPES, true)
            ? $this->storeImage($file, $base)
            : $this->storeDocument($file, $base, $mime);

        $media = Media::create([
            ...$attributes,
            'disk' => self::DISK,
            'original_name' => Str::limit(basename($file->getClientOriginalName()), 200, ''),
            'folder' => array_key_exists($folder, Media::FOLDERS) ? $folder : 'general',
            'alt' => $alt,
            'uploaded_by' => $user?->id,
        ]);

        Audit::record('uploaded', 'media', $media, "Uploaded {$media->original_name}", new: ['folder' => $media->folder, 'mime' => $media->mime], user: $user);

        return $media;
    }

    /** @return array<string, mixed> */
    private function storeImage(UploadedFile $file, string $base): array
    {
        $size = @getimagesize($file->getRealPath());
        if ($size === false || $size[0] * $size[1] > self::MAX_PIXELS) {
            throw new RuntimeException('This image is too large or could not be read.');
        }

        $source = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if (! $source instanceof GdImage) {
            throw new RuntimeException('This image could not be read.');
        }
        $source = $this->orient($source, $file);
        $width = imagesx($source);
        $height = imagesy($source);

        $variants = [];
        foreach (self::WIDTHS as $target) {
            if ($target < $width || $variants === []) {
                $w = min($target, $width);
                $variants[(string) $w] = $this->writeWebp($source, $w, "{$base}-{$w}.webp");
            }
        }
        $fullWidth = min($width, self::MAX_WIDTH);
        $path = $this->writeWebp($source, $fullWidth, "{$base}.webp");
        imagedestroy($source);

        return [
            'path' => $path,
            'mime' => 'image/webp',
            'size' => Storage::disk(self::DISK)->size($path),
            'width' => $fullWidth,
            'height' => (int) round($height * $fullWidth / $width),
            'variants' => $variants,
        ];
    }

    /** @return array<string, mixed> */
    private function storeDocument(UploadedFile $file, string $base, string $mime): array
    {
        if (! in_array($mime, self::DOCUMENT_TYPES, true)) {
            throw new RuntimeException('Only JPG, PNG, WebP images and PDF documents can be uploaded.');
        }

        $path = Storage::disk(self::DISK)->putFileAs(dirname($base), $file, basename($base).'.pdf');

        return ['path' => $path, 'mime' => $mime, 'size' => $file->getSize(), 'width' => null, 'height' => null, 'variants' => null];
    }

    private function writeWebp(GdImage $source, int $width, string $path): string
    {
        $height = (int) round(imagesy($source) * $width / imagesx($source));
        $canvas = imagecreatetruecolor($width, $height);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $width, $height, imagesx($source), imagesy($source));

        ob_start();
        imagewebp($canvas, null, self::QUALITY);
        $bytes = (string) ob_get_clean();
        imagedestroy($canvas);

        Storage::disk(self::DISK)->put($path, $bytes);

        return $path;
    }

    /** Phone photos store rotation in metadata; apply it before the metadata is dropped. */
    private function orient(GdImage $image, UploadedFile $file): GdImage
    {
        if (! function_exists('exif_read_data') || $file->getMimeType() !== 'image/jpeg') {
            return $image;
        }

        $orientation = (int) (@exif_read_data($file->getRealPath())['Orientation'] ?? 1);
        $angle = match ($orientation) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        return $angle === 0 ? $image : (imagerotate($image, $angle, 0) ?: $image);
    }
}
