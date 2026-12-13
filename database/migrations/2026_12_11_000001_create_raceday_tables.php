<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('racecourses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('city');
            $table->string('country_code', 2); // UK / US
            $table->string('timezone');
            $table->text('description');
            $table->text('visitor_guide')->nullable();
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('racecourse_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('country_code', 2);
            $table->dateTime('starts_at'); // stored in UTC
            $table->dateTime('ends_at');   // stored in UTC
            $table->string('distance')->nullable();
            $table->string('surface')->nullable();
            $table->string('race_type')->nullable();
            $table->text('description');
            $table->text('guide_body')->nullable();
            $table->string('affiliate_url')->nullable();
            $table->string('affiliate_button_text')->nullable();
            $table->string('ticket_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        Schema::create('runners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('number');
            $table->string('horse');
            $table->string('jockey');
            $table->string('trainer');
            $table->string('stable')->nullable();
            $table->string('age')->nullable();
            $table->string('form')->nullable();
            $table->string('result')->nullable();
            $table->timestamps();
        });

        Schema::create('guides', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category');
            $table->string('excerpt');
            $table->longText('body'); // trusted HTML written by site editors
            $table->string('author')->default('RaceDay Journal Team');
            $table->dateTime('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('guides');
        Schema::dropIfExists('runners');
        Schema::dropIfExists('events');
        Schema::dropIfExists('racecourses');
    }
};
