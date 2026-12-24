<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * An uploaded file in the media library. Images are referenced on the
 * website as "media/{id}" and documents by their public URL.
 */
final class Media extends Model
{
    public const FOLDERS = [
        'general' => 'General',
        'branding' => 'Logos and branding',
        'banners' => 'Banners',
        'apartments' => 'Apartments',
        'properties' => 'Properties',
        'spirits' => 'Spirits',
        'insights' => 'Insights',
        'documents' => 'Documents and brochures',
    ];

    protected $table = 'media';

    protected $fillable = [
        'disk', 'path', 'original_name', 'mime', 'size', 'width', 'height', 'variants', 'folder', 'alt', 'description', 'uploaded_by',
    ];

    protected function casts(): array
    {
        return ['variants' => 'array', 'size' => 'integer', 'width' => 'integer', 'height' => 'integer'];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime, 'image/');
    }

    /** The reference stored in content fields, such as an apartment photo. */
    public function reference(): string
    {
        return "media/{$this->id}";
    }

    public function url(?int $width = null): string
    {
        $path = $this->path;
        if ($width !== null && isset($this->variants[(string) $width])) {
            $path = $this->variants[(string) $width];
        }

        return Storage::disk($this->disk)->url($path);
    }
}
