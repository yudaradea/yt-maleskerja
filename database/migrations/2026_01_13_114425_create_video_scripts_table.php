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
        Schema::create('video_scripts', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('video_id')
                ->constrained('videos')
                ->cascadeOnDelete();

            $table->longText('content');
            $table->unsignedInteger('word_count')->nullable();
            $table->unsignedInteger('estimated_duration')->nullable(); // detik

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_scripts');
    }
};
