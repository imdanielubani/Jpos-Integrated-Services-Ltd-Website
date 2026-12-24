<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Http\Controllers\Controller;
use App\Media\MediaUploader;
use App\Media\MediaUsage;
use App\Models\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

final class MediaController extends Controller
{
    /** Upload limits in kilobytes. */
    private const MAX_IMAGE_KB = 10_240;

    private const MAX_DOCUMENT_KB = 15_360;

    public function index(Request $request): View
    {
        $folder = array_key_exists((string) $request->query('folder'), Media::FOLDERS) ? $request->query('folder') : null;
        $search = trim((string) $request->query('q'));
        $like = '%'.addcslashes(mb_substr($search, 0, 100), '%_\\').'%';

        $media = Media::query()
            ->when($folder, fn ($q) => $q->where('folder', $folder))
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('original_name', 'like', $like)->orWhere('alt', 'like', $like)))
            ->when($request->query('type') === 'documents', fn ($q) => $q->where('mime', 'not like', 'image/%'))
            ->when($request->query('type') === 'images', fn ($q) => $q->where('mime', 'like', 'image/%'))
            ->latest()->paginate(24)->withQueryString();

        return view('admin.media.index', ['media' => $media, 'folder' => $folder, 'search' => $search, 'type' => $request->query('type')]);
    }

    public function store(Request $request, MediaUploader $uploader): RedirectResponse
    {
        $data = $request->validate([
            'files' => ['required', 'array', 'max:20'],
            'files.*' => ['file', 'mimetypes:'.implode(',', [...MediaUploader::IMAGE_TYPES, ...MediaUploader::DOCUMENT_TYPES]), 'max:'.self::MAX_DOCUMENT_KB],
            'folder' => ['required', Rule::in(array_keys(Media::FOLDERS))],
            'alt' => ['nullable', 'string', 'max:300'],
        ], [
            'files.*.mimetypes' => 'Only JPG, PNG and WebP images or PDF documents can be uploaded.',
            'files.*.max' => 'Each file must be smaller than 15 MB.',
        ]);

        $stored = 0;
        $errors = [];
        foreach ($data['files'] as $file) {
            if (str_starts_with((string) $file->getMimeType(), 'image/') && $file->getSize() > self::MAX_IMAGE_KB * 1024) {
                $errors[] = "{$file->getClientOriginalName()}: images must be smaller than 10 MB.";

                continue;
            }
            try {
                $uploader->store($file, $data['folder'], $data['alt'] ?? null, $request->user());
                $stored++;
            } catch (RuntimeException $e) {
                $errors[] = "{$file->getClientOriginalName()}: {$e->getMessage()}";
            }
        }

        $redirect = to_route('admin.media.index', ['folder' => $data['folder']]);
        if ($stored > 0) {
            $redirect->with('success', $stored === 1 ? 'File uploaded.' : "{$stored} files uploaded.");
        }

        return $errors ? $redirect->with('error', implode(' ', $errors)) : $redirect;
    }

    public function edit(Media $medium): View
    {
        return view('admin.media.edit', ['item' => $medium, 'uses' => MediaUsage::of($medium)]);
    }

    public function update(Request $request, Media $medium): RedirectResponse
    {
        $medium->fill($request->validate([
            'alt' => [$medium->isImage() ? 'required' : 'nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:1000'],
            'folder' => ['required', Rule::in(array_keys(Media::FOLDERS))],
        ], ['alt.required' => 'Describe the image for people who cannot see it.']));

        Audit::save('media', $medium, "Updated {$medium->original_name}");

        return back()->with('success', 'Details saved.');
    }

    public function destroy(Media $medium): RedirectResponse
    {
        $uses = MediaUsage::of($medium);
        if ($uses !== []) {
            return back()->with('error', 'This file is still used on the website: '.implode('; ', $uses).'. Replace it there first.');
        }

        $paths = array_values(array_filter([$medium->path, ...array_values($medium->variants ?? [])]));
        Audit::record('deleted', 'media', $medium, "Deleted {$medium->original_name}", old: $medium->only(['original_name', 'path', 'folder']));
        $medium->delete();
        Storage::disk($medium->disk)->delete($paths);

        return to_route('admin.media.index')->with('success', 'File deleted.');
    }
}
