<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('content_strategies', function (Blueprint $table) {
            // UUID PK
            $table->uuid('id')->primary();

            // Relasi ke YouTube Channel
            $table->foreignUuid('youtube_channel_id')
                ->constrained('youtube_channels')
                ->cascadeOnDelete();

            // Info strategi
            $table->string('name'); // contoh: Shorts Edukasi Harian

            // Tipe & format video
            $table->enum('video_type', ['short', 'long']);
            $table->string('aspect_ratio'); // 9:16 / 16:9

            // Durasi (dalam detik)
            $table->unsignedInteger('min_duration');
            $table->unsignedInteger('max_duration');

            // Automation rule
            $table->unsignedInteger('uploads_per_day')->default(1);
            $table->unsignedInteger('upload_interval')->nullable();
            // interval dalam menit (opsional, untuk long video)

            // Konten style
            $table->string('language', 10)->default('id');
            $table->string('voice_style')->nullable();      // nanti mapping ke TTS
            $table->string('subtitle_style')->nullable();   // preset subtitle

            // Status
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_strategies');
    }
};
