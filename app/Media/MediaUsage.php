<?php

declare(strict_types=1);

namespace App\Media;

use App\Models\ApartmentImage;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Media;
use App\Models\PageSection;
use App\Models\Post;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Setting;

/**
 * Where a media item is used on the website, so it is never deleted while a
 * page still shows it.
 */
final class MediaUsage
{
    /** @return list<string> */
    public static function of(Media $media): array
    {
        $ref = $media->reference();
        $url = $media->url();
        $uses = [];

        foreach (ApartmentImage::with('apartment:id,name')->where('src', $ref)->get() as $image) {
            $uses[] = 'Apartment photo: '.($image->apartment?->name ?? 'deleted apartment');
        }
        foreach (PropertyImage::with('property:id,title')->where('src', $ref)->get() as $image) {
            $uses[] = 'Listing photo: '.($image->property?->title ?? 'deleted listing');
        }
        foreach (Brand::withTrashed()->where('image', $ref)->orWhere('spec_sheet', $url)->pluck('name') as $name) {
            $uses[] = "Brand: {$name}";
        }
        foreach (Property::withTrashed()->where('floor_plan', $url)->orWhere('brochure', $url)->pluck('title') as $title) {
            $uses[] = "Listing document: {$title}";
        }
        foreach (Post::withTrashed()->where('image', $ref)->pluck('title') as $title) {
            $uses[] = "Insight: {$title}";
        }
        foreach (Banner::where('image', $ref)->orWhere('mobile_image', $ref)->pluck('title') as $title) {
            $uses[] = "Banner: {$title}";
        }
        $quoted = '%"'.$ref.'"%';
        foreach (PageSection::where('content', 'like', $quoted)->orWhere('draft', 'like', $quoted)->get(['page', 'label']) as $section) {
            $uses[] = "Page section: {$section->label} ({$section->page})";
        }
        foreach (Setting::where('value', 'like', $quoted)->pluck('key') as $key) {
            $uses[] = "Setting: {$key}";
        }

        return $uses;
    }
}
