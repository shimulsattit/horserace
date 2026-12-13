<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Raw/normalised meetings synced from an external racing API
        // (currently FormFav free tier, demo/testing only). Kept separate
        // from the curated sample events so a failed sync never touches
        // the demo data shown on the site.
        Schema::create('api_meetings', function (Blueprint $table) {
            $table->id();
            $table->string('source')->default('formfav');
            $table->string('country_code', 2); // gb / us (FormFav country codes)
            $table->string('timezone');
            $table->date('meeting_date');
            $table->string('venue_name');
            $table->string('venue_slug')->nullable();
            $table->unsignedInteger('races_count')->default(0);
            $table->json('raw_payload')->nullable();
            $table->dateTime('synced_at')->nullable();
            $table->timestamps();

            $table->unique(['source', 'country_code', 'meeting_date', 'venue_name'], 'api_meetings_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_meetings');
    }
};
