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
        Schema::create('video_subtitles', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('video_id')
                ->constrained('videos')
                ->cascadeOnDelete();

            $table->json('subtitle_json');        // timing + text
            $table->string('subtitle_srt_path')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_subtitles');
    }
};
