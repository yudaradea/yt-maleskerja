<?php

namespace App\Jobs;

use App\Models\Video;
use App\Enums\VideoStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateVoiceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Video $video) {}

    public function handle(): void
    {
        if (!$this->video->transition(
            VideoStatus::SCRIPT_GENERATED,
            VideoStatus::VOICE_GENERATED
        )) {
            return;
        }

        $this->video->refresh();

        // Simulasi TTS
        $this->video->voice()->create([
            'provider' => 'dummy',
            'voice_name' => 'default',
            'audio_path' => 'voices/dummy.mp3',
            'duration' => 50,
        ]);

        GenerateSubtitleJob::dispatch($this->video);
    }
}
