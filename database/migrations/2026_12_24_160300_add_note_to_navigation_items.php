<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('navigation_items', function (Blueprint $table): void {
            $table->string('note', 120)->nullable()->after('label');
            $table->string('group_key', 40)->nullable()->after('menu'); // stable key for system groups such as footer columns
        });
    }

    public function down(): void
    {
        Schema::table('navigation_items', function (Blueprint $table): void {
            $table->dropColumn(['note', 'group_key']);
        });
    }
};
