<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('body')->nullable();
            $table->boolean('is_published')->default(false);
            $table->string('seo_title', 65)->nullable();
            $table->string('seo_desc', 165)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pages'); }
};
