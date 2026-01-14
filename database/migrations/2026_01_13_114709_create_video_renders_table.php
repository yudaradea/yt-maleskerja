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
        Schema::create('video_renders', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('video_id')
                ->constrained('videos')
                ->cascadeOnDelete();

            $table->string('video_path');
            $table->string('resolution')->default('1080x1920');
            $table->unsignedInteger('fps')->default(30);
            $table->unsignedInteger('duration')->nullable(); // detik

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_renders');
    }
};
