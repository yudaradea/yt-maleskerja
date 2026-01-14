<?php

namespace App\Jobs;

use App\Models\Video;
use App\Enums\VideoStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UploadYoutubeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Video $video) {}

    public function handle(): void
    {
        if (!$this->video->transition(
            VideoStatus::RENDERED,
            VideoStatus::UPLOADING
        )) {
            return;
        }

        $this->video->refresh();

        $this->video->youtubeUpload()->create([
            'title' => $this->video->topic,
            'description' => 'Deskripsi dummy',
            'visibility' => 'public',
            'uploaded_at' => now(),
        ]);

        $this->video->update([
            'status' => VideoStatus::UPLOADED,
        ]);
    }
}
