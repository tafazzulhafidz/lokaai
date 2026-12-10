<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('contributions', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('title'); $table->string('category'); $table->string('region'); $table->text('description'); $table->text('meaning')->nullable(); $table->string('source_name')->nullable(); $table->string('source_url')->nullable(); $table->string('status')->default('pending'); $table->text('review_note')->nullable(); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('contributions'); }
};
