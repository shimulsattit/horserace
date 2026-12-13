<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        foreach (['guides', 'events'] as $table) {
            Schema::table($table, function (Blueprint $t) use ($table) {
                if (! Schema::hasColumn($table, 'image_path')) $t->string('image_path')->nullable();
                if (! Schema::hasColumn($table, 'image_url')) $t->string('image_url', 2048)->nullable();
                if (! Schema::hasColumn($table, 'image_alt')) $t->string('image_alt')->nullable();
            });
        }
    }
    public function down(): void {
        foreach (['guides', 'events'] as $table) {
            Schema::table($table, function (Blueprint $t) use ($table) {
                foreach (['image_path', 'image_url', 'image_alt'] as $col) {
                    if (Schema::hasColumn($table, $col)) $t->dropColumn($col);
                }
            });
        }
    }
};
