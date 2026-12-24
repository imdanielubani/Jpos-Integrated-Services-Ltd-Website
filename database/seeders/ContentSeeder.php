<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Content\HomeSections;
use App\Content\SiteMenus;
use App\Mail\EmailTemplates;
use App\Models\Apartment;
use App\Models\Brand;
use App\Models\Faq;
use App\Models\PageSection;
use App\Models\Post;
use App\Models\Property;
use App\Models\Testimonial;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Imports the website's existing content from resources/data into the
 * database, once. Records that already exist are left untouched, so the
 * seeder is safe to run again after the team has edited content.
 */
final class ContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->apartments();
            $this->brands();
            $this->properties();
            $this->posts();
            $this->faqs();
            $this->testimonials();
            $this->legal();
            app(HomeSections::class)->sync();
            app(SiteMenus::class)->seed();
            EmailTemplates::sync();
        });
    }

    private function legal(): void
    {
        foreach ($this->rows('legal') as $page => $sections) {
            $order = 0;
            foreach ($sections as $key => [$heading, $body]) {
                $order++;
                if (PageSection::where('page', $page)->where('key', $key)->exists()) {
                    continue;
                }
                PageSection::create([
                    'page' => $page, 'key' => $key, 'label' => $heading, 'sort_order' => $order,
                    'content' => ['heading' => $heading, 'body' => $body, 'published_on' => config('jpos.legal_updated')],
                ]);
            }
        }
    }

    private function rows(string $source): array
    {
        return require resource_path("data/{$source}.php");
    }

    private function apartments(): void
    {
        $today = CarbonImmutable::today();

        foreach ($this->rows('apartments') as $order => $row) {
            if (Apartment::withTrashed()->where('slug', $row['slug'])->exists()) {
                continue;
            }

            $rates = $row['rates'] ?? [];
            $apartment = Apartment::create([
                'slug' => $row['slug'],
                'name' => $row['name'],
                'status' => 'published',
                'featured' => $row['featured'] ?? false,
                'verified' => $row['verified'] ?? false,
                'city_key' => $row['city_key'],
                'city' => $row['city'],
                'area' => $row['area'] ?? null,
                'summary' => $row['summary'],
                'description' => $row['description'] ?? [],
                'bedrooms' => $row['bedrooms'] ?? null,
                'bathrooms' => $row['bathrooms'] ?? null,
                'max_guests' => $row['max_guests'] ?? null,
                'key_amenity' => $row['key_amenity'] ?? null,
                'amenities' => $row['amenities'] ?? [],
                'house_rules' => $row['house_rules'] ?? [],
                'nightly_rate' => $rates['nightly'] ?? null,
                'weekly_rate' => $rates['weekly'] ?? null,
                'monthly_rate' => $rates['monthly'] ?? null,
                'cleaning_fee' => $rates['cleaning_fee'] ?? null,
                'caution_deposit' => $rates['caution_deposit'] ?? null,
                'sort_order' => $order + 1,
            ]);

            foreach ($row['photos'] ?? [] as $i => $photo) {
                $apartment->images()->create(['src' => $photo['src'], 'alt' => $photo['alt'], 'sort_order' => $i + 1]);
            }

            // Example dates in the data file are relative to today.
            foreach ($row['unavailable'] ?? [] as $range) {
                $apartment->blockedDates()->create([
                    'starts_on' => $today->modify($range['from']),
                    'ends_on' => $today->modify($range['to']),
                ]);
            }
        }
    }

    private function brands(): void
    {
        foreach ($this->rows('brands') as $row) {
            Brand::withTrashed()->firstOrCreate(['slug' => $row['slug']], [
                'name' => $row['name'],
                'status' => 'published',
                'house' => $row['house'] ?? null,
                'category' => $row['category'],
                'style' => $row['style'] ?? null,
                'abv' => $row['abv'] ?? null,
                'sizes' => $row['sizes'] ?? [],
                'origin' => $row['origin'] ?? null,
                'story' => $row['story'] ?? null,
                'tasting_notes' => $row['tasting_notes'] ?? null,
                'serving' => $row['serving'] ?? [],
                'awards' => $row['awards'] ?? [],
                'trade_use' => $row['trade_use'] ?? null,
                'image' => $row['image'] ?? null,
                'source' => $row['source'] ?? null,
                'sort_order' => $row['sort_order'] ?? 0,
            ]);
        }
    }

    private function properties(): void
    {
        foreach ($this->rows('properties') as $order => $row) {
            if (Property::withTrashed()->where('slug', $row['slug'])->exists()) {
                continue;
            }

            $property = Property::create([
                ...collect($row)->only([
                    'slug', 'title', 'type', 'city_key', 'city', 'area', 'summary', 'description', 'price', 'price_period',
                    'bedrooms', 'bathrooms', 'size_sqm', 'features', 'title_document', 'listed_at',
                ])->all(),
                'status' => 'published',
                'featured' => $row['featured'] ?? false,
                'verified' => $row['verified'] ?? false,
                'features' => $row['features'] ?? [],
                'sort_order' => $order + 1,
            ]);

            foreach ($row['photos'] ?? [] as $i => $photo) {
                $property->images()->create(['src' => $photo['src'], 'alt' => $photo['alt'], 'sort_order' => $i + 1]);
            }
        }
    }

    private function posts(): void
    {
        foreach ($this->rows('posts') as $row) {
            Post::withTrashed()->firstOrCreate(['slug' => $row['slug']], [
                ...collect($row)->only(['title', 'excerpt', 'category', 'published_at', 'reading_minutes', 'image', 'image_alt', 'body'])->all(),
                'status' => 'published',
            ]);
        }
    }

    private function faqs(): void
    {
        if (Faq::query()->exists()) {
            return;
        }

        foreach ($this->rows('faqs') as $order => $row) {
            Faq::create([...$row, 'is_published' => true, 'sort_order' => $order + 1]);
        }
    }

    private function testimonials(): void
    {
        if (Testimonial::query()->exists()) {
            return;
        }

        // Entries in the data file are real reviews given with permission.
        foreach ($this->rows('testimonials') as $order => $row) {
            Testimonial::create([...$row, 'is_published' => true, 'consent_confirmed' => true, 'sort_order' => $order + 1]);
        }
    }
}
