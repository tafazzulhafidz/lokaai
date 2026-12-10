<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('cultural_entries', function (Blueprint $table) { $table->id(); $table->string('title'); $table->string('slug')->unique(); $table->string('category'); $table->string('region')->default('Jawa Barat'); $table->string('summary', 500); $table->longText('content'); $table->text('meaning')->nullable(); $table->string('source_name')->nullable(); $table->string('source_url')->nullable(); $table->string('verification_status')->default('demo'); $table->json('related_slugs')->nullable(); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('cultural_entries'); }
};
