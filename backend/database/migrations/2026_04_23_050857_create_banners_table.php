<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image_url');
            $table->string('link_url')->nullable();
            $table->enum('slot', ['leaderboard','rectangle','billboard','mobile_sticky','infeed_1','infeed_2']);
            $table->boolean('is_active')->default(true);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedBigInteger('click_count')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('banners'); }
};
