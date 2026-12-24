<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Settings, branding history, media, navigation, editable page content,
 * banners, email templates and logs, notifications and the audit trail.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('job_title', 120)->nullable()->after('name');
            $table->boolean('is_active')->default(true)->after('password');
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
            $table->foreignId('invited_by')->nullable()->constrained('users')->nullOnDelete();
        });

        Schema::create('settings', function (Blueprint $table): void {
            $table->id();
            $table->string('key')->unique();
            $table->json('value')->nullable();
            $table->timestamps();
        });

        Schema::create('setting_revisions', function (Blueprint $table): void {
            $table->id();
            $table->string('group', 40)->index(); // branding, contact, whatsapp, seo, email
            $table->json('values');
            $table->string('label', 120)->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('media', function (Blueprint $table): void {
            $table->id();
            $table->string('disk', 20)->default('public');
            $table->string('path')->unique();
            $table->string('original_name');
            $table->string('mime', 100);
            $table->unsignedBigInteger('size');
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->json('variants')->nullable();
            $table->string('folder', 40)->default('general')->index();
            $table->string('alt', 300)->nullable();
            $table->text('description')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('navigation_items', function (Blueprint $table): void {
            $table->id();
            $table->string('menu', 20)->default('main')->index(); // main, footer
            $table->foreignId('parent_id')->nullable()->constrained('navigation_items')->cascadeOnDelete();
            $table->string('label', 80);
            $table->string('route_name', 120)->nullable();
            $table->string('url', 300)->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->boolean('is_system')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('page_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('page', 40)->index(); // home, about, contact, privacy, terms
            $table->string('key', 60);
            $table->string('label', 120);
            $table->json('content');
            $table->json('draft')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['page', 'key']);
        });

        Schema::create('banners', function (Blueprint $table): void {
            $table->id();
            $table->string('placement', 40)->index(); // page header or promotional slot
            $table->string('title', 160);
            $table->string('image');
            $table->string('mobile_image')->nullable();
            $table->string('alt', 300);
            $table->text('description')->nullable();
            $table->string('link_url', 300)->nullable();
            $table->string('link_label', 60)->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('email_templates', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 60)->unique();
            $table->string('name', 120);
            $table->string('audience', 20); // team, customer, account
            $table->string('subject', 200);
            $table->string('heading', 200);
            $table->text('intro')->nullable();
            $table->text('body');
            $table->string('button_label', 60)->nullable();
            $table->string('button_url', 300)->nullable();
            $table->text('footer')->nullable();
            $table->json('variables');
            $table->boolean('is_enabled')->default(true);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('email_logs', function (Blueprint $table): void {
            $table->id();
            $table->string('template_key', 60)->nullable()->index();
            $table->string('recipient', 190)->index();
            $table->string('subject', 200);
            $table->string('status', 20)->default('queued')->index(); // queued, sent, failed
            $table->text('error')->nullable();
            $table->boolean('is_test')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('user_name', 120)->nullable();
            $table->string('action', 60)->index();
            $table->string('module', 40)->index();
            $table->nullableMorphs('auditable');
            $table->string('description', 300)->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->json('context')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 300)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('notifications', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['notifications', 'audit_logs', 'email_logs', 'email_templates', 'banners', 'page_sections', 'navigation_items', 'media', 'setting_revisions', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('invited_by');
            $table->dropColumn(['job_title', 'is_active', 'last_login_at', 'last_login_ip']);
        });
    }
};
