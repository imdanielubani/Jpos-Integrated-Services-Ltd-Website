<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Everything visitors send in. Every form submission becomes a lead in one
 * inbox; trade accounts, quotes and property submissions keep their own
 * records for the review steps each one needs. WhatsApp booking taps are
 * tracked separately because they carry no contact details.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table): void {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->string('division', 20)->index(); // apartments, spirits, real_estate, general
            $table->string('category', 40)->index();
            $table->string('status', 20)->default('new')->index();
            $table->string('name', 120);
            $table->string('email', 190)->nullable()->index();
            $table->string('phone', 40)->nullable();
            $table->string('company', 160)->nullable();
            $table->string('subject', 200)->nullable();
            $table->text('message')->nullable();
            $table->json('details')->nullable();
            $table->nullableMorphs('subject_record');
            $table->string('source_page', 300)->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('first_contacted_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            $table->index(['created_at', 'division']);
        });

        Schema::create('lead_notes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kind', 20)->default('note'); // note, call, email, whatsapp, status
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('booking_enquiries', function (Blueprint $table): void {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->foreignId('apartment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('apartment_name', 160);
            $table->date('checkin')->nullable();
            $table->date('checkout')->nullable();
            $table->unsignedSmallInteger('nights')->nullable();
            $table->unsignedTinyInteger('guests')->nullable();
            $table->unsignedBigInteger('estimate')->nullable();
            $table->string('customer_name', 120)->nullable();
            $table->string('customer_phone', 40)->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->string('source_page', 300)->nullable();
            $table->timestamp('whatsapp_opened_at')->nullable();
            $table->text('outcome_note')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['created_at', 'status']);
        });

        Schema::create('trade_accounts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->string('business_name', 160);
            $table->string('contact_name', 120);
            $table->string('email', 190);
            $table->string('phone', 40);
            $table->string('business_type', 60);
            $table->string('city', 120);
            $table->string('registration_number', 60)->nullable();
            $table->string('licence_path')->nullable();
            $table->json('details')->nullable();
            $table->string('status', 20)->default('pending')->index(); // pending, approved, rejected
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->text('decision_note')->nullable();
            $table->timestamps();
        });

        Schema::create('quote_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference', 20)->unique();
            $table->string('business_name', 160);
            $table->string('contact_name', 120);
            $table->string('email', 190);
            $table->string('phone', 40);
            $table->string('business_type', 60)->nullable();
            $table->string('delivery_location', 160)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('new')->index(); // new, in_review, quoted, won, lost, closed
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('quote_request_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('quote_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->string('brand_name', 160);
            $table->unsignedInteger('cases')->nullable();
            $table->timestamps();
        });

        Schema::create('property_submissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference', 20)->unique();
            $table->string('owner_name', 120);
            $table->string('email', 190);
            $table->string('phone', 40);
            $table->string('relationship', 40)->nullable();
            $table->string('listing_type', 20);
            $table->string('property_type', 60)->nullable();
            $table->string('location', 200);
            $table->unsignedBigInteger('asking_price')->nullable();
            $table->unsignedTinyInteger('bedrooms')->nullable();
            $table->text('description')->nullable();
            $table->json('details')->nullable();
            $table->string('status', 20)->default('new')->index(); // new, info_requested, approved, rejected, converted
            $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->text('decision_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['property_submissions', 'quote_request_items', 'quote_requests', 'trade_accounts', 'booking_enquiries', 'lead_notes', 'leads'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
