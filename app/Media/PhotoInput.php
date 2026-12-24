<?php

declare(strict_types=1);

namespace App\Media;

use App\Models\Media;
use App\Support\ResponsiveImage;
use InvalidArgumentException;

/**
 * Validation and preview helpers for photo lists picked in the dashboard.
 * A photo is either a media library image ("media/12") or one of the
 * images bundled with the website.
 */
final class PhotoInput
{
    /** @return array<string, mixed> */
    public static function rules(string $field = 'photos', int $max = 30): array
    {
        return [
            $field => ['nullable', 'array', "max:{$max}"],
            "{$field}.*.src" => ['required', 'string', 'max:200', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! self::exists((string) $value)) {
                    $fail('One of the chosen photos no longer exists. Remove it and choose another.');
                }
            }],
            "{$field}.*.alt" => ['required', 'string', 'max:300'],
        ];
    }

    public static function exists(string $src): bool
    {
        try {
            ResponsiveImage::make($src);

            return true;
        } catch (InvalidArgumentException) {
            return false;
        }
    }

    /** Small preview address for a stored photo, or null if it cannot be shown. */
    public static function thumb(string $src): ?string
    {
        try {
            return ResponsiveImage::make($src)->url(ResponsiveImage::make($src)->widths[0]);
        } catch (InvalidArgumentException) {
            return null;
        }
    }

    /**
     * Library images for the picker.
     *
     * @return list<array{src: string, thumb: string, alt: string, name: string}>
     */
    public static function library(?string $folder = null): array
    {
        return Media::query()->where('mime', 'like', 'image/%')
            ->when($folder, fn ($q) => $q->orderByRaw('folder = ? desc', [$folder]))
            ->latest()->limit(300)->get()
            ->map(fn (Media $media): array => [
                'src' => $media->reference(),
                'thumb' => $media->url(480),
                'alt' => (string) $media->alt,
                'name' => $media->original_name,
            ])->all();
    }

    /**
     * @param  list<array{src: string, alt: string}>|null  $photos
     * @return list<array{src: string, alt: string, thumb: ?string}>
     */
    public static function forForm(?array $photos): array
    {
        return collect($photos ?? [])
            ->map(fn (array $photo): array => ['src' => $photo['src'], 'alt' => $photo['alt'] ?? '', 'thumb' => self::thumb($photo['src'])])
            ->values()->all();
    }
}
