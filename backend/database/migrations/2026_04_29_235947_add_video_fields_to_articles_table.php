<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->enum('video_type', ['upload', 'youtube'])->nullable()->after('cover_caption');
            $table->string('video_url')->nullable()->after('video_type');
            $table->string('video_thumbnail')->nullable()->after('video_url');
            $table->string('video_caption')->nullable()->after('video_thumbnail');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['video_type', 'video_url', 'video_thumbnail', 'video_caption']);
        });
    }
};
