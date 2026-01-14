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
        Schema::create('youtube_uploads', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('video_id')
                ->constrained('videos')
                ->cascadeOnDelete();

            $table->string('youtube_video_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('hashtags')->nullable();
            $table->string('visibility')->default('public');
            $table->timestamp('uploaded_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('youtube_uploads');
    }
};
