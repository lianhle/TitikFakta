<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('body');
            $table->string('cover_image')->nullable();
            $table->string('cover_caption')->nullable();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories');
            $table->enum('status', [
                'draft','in_review','needs_revision','approved',
                'scheduled','published','unpublished','archived','rejected'
            ])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->boolean('is_breaking')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->unsignedBigInteger('view_count')->default(0);
            $table->string('seo_title', 65)->nullable();
            $table->string('seo_desc', 165)->nullable();
            $table->string('canonical_url')->nullable();
            $table->text('correction_note')->nullable();
            $table->text('revision_note')->nullable(); // catatan revisi dari editor
            $table->unsignedTinyInteger('read_time_min')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('published_at');
            $table->index('author_id');
            $table->index('category_id');
            if (DB::getDriverName() !== 'sqlite') {
                $table->fullText(['title', 'body']);
            }
        });
    }
    public function down(): void { Schema::dropIfExists('articles'); }
};
