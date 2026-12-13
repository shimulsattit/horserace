<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Curated fixtures link to the official organiser page until
            // real affiliate links replace them.
            $table->string('official_url')->nullable();
            // date_confirmed | provisional | tbd | date_changed
            // Anything other than a confirmed start time is shown as a
            // date only, never as a specific published start time.
            $table->string('time_status')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['official_url', 'time_status']);
        });
    }
};
