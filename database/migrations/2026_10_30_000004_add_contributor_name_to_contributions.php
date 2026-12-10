<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('contributions', fn (Blueprint $table) => $table->string('contributor_name', 120)->nullable());
    }

    public function down(): void
    {
        Schema::table('contributions', fn (Blueprint $table) => $table->dropColumn('contributor_name'));
    }
};
