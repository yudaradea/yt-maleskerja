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
        Schema::create('youtube_channels', function (Blueprint $table) {
            // UUID primary key
            $table->uuid('id')->primary();

            // Relasi ke users (starterpack pakai UUID juga)
            $table->foreignUuid('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Identitas channel
            $table->string('name'); // nama internal
            $table->string('youtube_channel_id')->unique(); // ID channel asli YouTube

            // OAuth
            $table->text('access_token');
            $table->text('refresh_token')->nullable();
            $table->timestamp('token_expires_at')->nullable();

            // Default config channel
            $table->string('default_language', 10)->default('id');
            $table->string('timezone')->default('Asia/Jakarta');

            // Status channel
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('you_tube_channels');
    }
};
