<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Each administrator chooses whether enquiries reach their own inbox and whether dashboard alerts play a sound. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('email_alerts')->default(true)->after('is_active');
            $table->boolean('alert_sound')->default(true)->after('email_alerts');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['email_alerts', 'alert_sound']);
        });
    }
};
