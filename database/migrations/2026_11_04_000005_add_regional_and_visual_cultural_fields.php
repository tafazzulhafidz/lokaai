<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('contributions', function (Blueprint $table) {
            $table->string('province', 120)->nullable();
            $table->string('image_path', 1024)->nullable();
            $table->string('image_caption', 300)->nullable();
        });

        Schema::table('cultural_entries', function (Blueprint $table) {
            $table->string('province', 120)->nullable();
            $table->string('image_path', 1024)->nullable();
            $table->string('image_caption', 300)->nullable();
            $table->foreignId('contribution_id')->nullable()->unique()->constrained('contributions')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('cultural_entries', function (Blueprint $table) {
            $table->dropForeign(['contribution_id']);
            $table->dropUnique(['contribution_id']);
            $table->dropColumn(['province', 'image_path', 'image_caption', 'contribution_id', 'published_at']);
        });

        Schema::table('contributions', function (Blueprint $table) {
            $table->dropColumn(['province', 'image_path', 'image_caption']);
        });
    }
};
