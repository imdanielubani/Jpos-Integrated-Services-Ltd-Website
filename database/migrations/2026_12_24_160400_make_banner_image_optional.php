<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** A homepage promotion strip may be text only; header banners still require a photo in the form. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table): void {
            $table->string('image')->nullable()->change();
            $table->string('alt', 300)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table): void {
            $table->string('image')->nullable(false)->change();
            $table->string('alt', 300)->nullable(false)->change();
        });
    }
};
