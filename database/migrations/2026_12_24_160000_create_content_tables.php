<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Public website content: apartments, spirits brands, property listings,
 * insights, FAQs and testimonials. Lists that are only ever edited and shown
 * as a whole (amenities, house rules, paragraphs) are stored as JSON.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apartments', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('status', 20)->default('draft')->index(); // draft, published, archived
            $table->boolean('featured')->default(false)->index();
            $table->boolean('verified')->default(false);
            $table->string('city_key', 40)->index();
            $table->string('city', 80);
            $table->string('area', 120)->nullable();
            $table->string('summary', 400);
            $table->json('description');
            $table->unsignedTinyInteger('bedrooms')->nullable();
            $table->unsignedTinyInteger('bathrooms')->nullable();
            $table->unsignedTinyInteger('max_guests')->nullable();
            $table->string('key_amenity', 120)->nullable();
            $table->json('amenities');
            $table->json('house_rules');
            $table->char('currency', 3)->default('NGN');
            $table->unsignedBigInteger('nightly_rate')->nullable();
            $table->unsignedBigInteger('weekly_rate')->nullable();
            $table->unsignedBigInteger('monthly_rate')->nullable();
            $table->unsignedBigInteger('cleaning_fee')->nullable();
            $table->unsignedBigInteger('caution_deposit')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('video_url')->nullable();
            $table->text('whatsapp_message')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('apartment_images', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('apartment_id')->constrained()->cascadeOnDelete();
            $table->string('src');
            $table->string('alt', 300);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['apartment_id', 'sort_order']);
        });

        Schema::create('apartment_blocked_dates', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('apartment_id')->constrained()->cascadeOnDelete();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->string('note', 200)->nullable();
            $table->timestamps();
            $table->index(['apartment_id', 'starts_on']);
        });

        Schema::create('brands', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('status', 20)->default('draft')->index();
            $table->boolean('featured')->default(false);
            $table->string('house')->nullable();
            $table->string('category', 60)->index();
            $table->string('style')->nullable();
            $table->decimal('abv', 4, 1)->nullable();
            $table->json('sizes');
            $table->string('origin')->nullable();
            $table->text('story')->nullable();
            $table->text('tasting_notes')->nullable();
            $table->json('serving');
            $table->json('awards');
            $table->text('trade_use')->nullable();
            $table->string('image')->nullable();
            $table->string('spec_sheet')->nullable();
            $table->string('source')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('properties', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('type', 20)->index(); // sale, rent, land, commercial, off-plan
            $table->string('status', 20)->default('draft')->index();
            $table->boolean('featured')->default(false)->index();
            $table->boolean('verified')->default(false);
            $table->string('city_key', 40)->index();
            $table->string('city', 80);
            $table->string('area', 120)->nullable();
            $table->string('summary', 400);
            $table->json('description');
            $table->unsignedBigInteger('price')->nullable();
            $table->char('currency', 3)->default('NGN');
            $table->string('price_period', 20)->nullable();
            $table->unsignedTinyInteger('bedrooms')->nullable();
            $table->unsignedTinyInteger('bathrooms')->nullable();
            $table->unsignedInteger('size_sqm')->nullable();
            $table->json('features');
            $table->string('title_document')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('floor_plan')->nullable();
            $table->string('brochure')->nullable();
            $table->date('listed_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('property_images', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('src');
            $table->string('alt', 300);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['property_id', 'sort_order']);
        });

        Schema::create('posts', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('excerpt', 400);
            $table->string('category', 60);
            $table->string('status', 20)->default('draft')->index();
            $table->date('published_at')->nullable()->index();
            $table->unsignedTinyInteger('reading_minutes')->default(3);
            $table->string('image')->nullable();
            $table->string('image_alt', 300)->nullable();
            $table->json('body');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('faqs', function (Blueprint $table): void {
            $table->id();
            $table->string('topic', 80)->index();
            $table->string('question', 300);
            $table->text('answer');
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table): void {
            $table->id();
            $table->text('quote');
            $table->string('name', 120);
            $table->string('context', 160)->nullable();
            $table->string('source', 80)->nullable();
            $table->boolean('is_published')->default(false);
            $table->boolean('consent_confirmed')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['testimonials', 'faqs', 'posts', 'property_images', 'properties', 'brands', 'apartment_blocked_dates', 'apartment_images', 'apartments'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
