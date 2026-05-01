<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modify the default users table to add role, avatar, bio, etc.
return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('email')->constrained()->nullOnDelete();
            $table->string('slug')->nullable()->unique()->after('name');
            $table->string('avatar')->nullable()->after('role_id');
            $table->text('bio')->nullable()->after('avatar');
            $table->string('social_twitter')->nullable()->after('bio');
            $table->string('social_instagram')->nullable()->after('social_twitter');
            $table->boolean('is_active')->default(true)->after('social_instagram');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn(['role_id','slug','avatar','bio','social_twitter','social_instagram','is_active','last_login_at']);
        });
    }
};
