<?php

namespace App\Jobs;

use App\Models\Video;
use App\Enums\VideoStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateSubtitleJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Video $video) {}

    public function handle(): void
    {
        if (!$this->video->transition(
            VideoStatus::VOICE_GENERATED,
            VideoStatus::SUBTITLE_GENERATED
        )) {
            return;
        }

        $this->video->refresh();

        $this->video->subtitle()->create([
            'subtitle_json' => [
                ['start' => 0, 'end' => 2, 'text' => 'Halo'],
                ['start' => 2, 'end' => 5, 'text' => 'Ini subtitle dummy'],
            ],
        ]);

        RenderVideoJob::dispatch($this->video);
    }
}
