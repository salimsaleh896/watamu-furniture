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
        Schema::table('furniture', function (Blueprint $table) {
            $table->string('image')->nullable(); // For the main photo
            $table->string('video')->nullable(); // For the video clip
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('furniture', function (Blueprint $table) {
            $table->dropColumn(['image', 'video']);
        });
    }
};
