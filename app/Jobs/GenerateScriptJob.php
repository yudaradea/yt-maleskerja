<?php

namespace App\Jobs;

use App\Models\Video;
use App\Enums\VideoStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateScriptJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Video $video) {}

    public function handle(): void
    {
        if (!$this->video->transition(
            VideoStatus::DRAFT,
            VideoStatus::SCRIPT_GENERATED
        )) {
            return;
        }

        // 🔥 WAJIB
        $this->video->refresh();

        $this->video->script()->create([
            'content' => 'Ini script dummy untuk topik: ' . $this->video->topic,
            'word_count' => 120,
            'estimated_duration' => 50,
        ]);

        GenerateVoiceJob::dispatch($this->video);
    }
}
