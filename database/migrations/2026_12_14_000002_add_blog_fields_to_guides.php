<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guides', function (Blueprint $table) {
            // Blog/guide admin: drafts stay hidden from the public site.
            // Existing seeded guides default to published, as before.
            $table->string('status')->default('published')->index();
            $table->string('seo_title')->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->string('focus_keyword')->nullable();
            $table->string('tags')->nullable();
            $table->boolean('is_featured')->default(false);
            // Seeded guides contain trusted editor HTML; posts written in
            // the admin panel use a safe markdown subset instead.
            $table->string('body_format')->default('html');
        });
    }

    public function down(): void
    {
        Schema::table('guides', function (Blueprint $table) {
            $table->dropColumn([
                'status', 'seo_title', 'meta_description', 'focus_keyword',
                'tags', 'is_featured', 'body_format',
            ]);
        });
    }
};
