<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table) {
            // UUID PK
            $table->uuid('id')->primary();

            // Relasi ke content strategy
            $table->foreignUuid('content_strategy_id')
                ->constrained('content_strategies')
                ->cascadeOnDelete();

            // Data konten
            $table->string('topic'); // topik video
            $table->text('description')->nullable();

            // State machine status
            $table->string('status');
            // contoh: draft, script_generated, rendering, uploaded, failed

            // Scheduling
            $table->timestamp('scheduled_at')->nullable();

            // Execution timing
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();

            // Error tracking
            $table->text('error_message')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
