<?php

namespace App\Jobs;

use App\Models\Video;
use App\Enums\VideoStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RenderVideoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Video $video) {}

    public function handle(): void
    {
        if (!$this->video->transition(
            VideoStatus::SUBTITLE_GENERATED,
            VideoStatus::RENDERING
        )) {
            return;
        }

        $this->video->refresh();

        sleep(1);

        $this->video->render()->create([
            'video_path' => 'renders/dummy.mp4',
            'duration' => 50,
        ]);

        $this->video->update([
            'status' => VideoStatus::RENDERED,
        ]);

        UploadYoutubeJob::dispatch($this->video);
    }
}
