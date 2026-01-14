<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\UUID;
use App\Enums\VideoStatus;
use Illuminate\Support\Facades\DB;

class Video extends Model
{
    use HasFactory, UUID;

    protected $fillable = [
        'content_strategy_id',
        'topic',
        'description',
        'status',
        'scheduled_at',
        'started_at',
        'finished_at',
        'error_message',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'started_at'   => 'datetime',
        'finished_at'  => 'datetime',
    ];

    public function isStatus(string $status): bool
    {
        return $this->status === $status;
    }

    public function markAs(string $status): self
    {
        $this->update([
            'status' => $status,
        ]);

        return $this;
    }

    public function markDraft(): self
    {
        return $this->markAs(VideoStatus::DRAFT);
    }

    public function markFailed(string $message = null): self
    {
        $this->update([
            'status' => VideoStatus::FAILED,
            'error_message' => $message,
        ]);

        return $this;
    }

    protected static function booted()
    {
        static::creating(function ($video) {
            if (empty($video->status)) {
                $video->status = VideoStatus::DRAFT;
            }
        });
    }

    public function transition(string $from, string $to): bool
    {
        return DB::table('videos')
            ->where('id', $this->id)
            ->where('status', $from)
            ->update([
                'status' => $to,
                'updated_at' => now(),
            ]) === 1;
    }


    /**
     * Relasi ke Content Strategy dan table lainnya
     */
    public function contentStrategy()
    {
        return $this->belongsTo(ContentStrategy::class);
    }

    public function script()
    {
        return $this->hasOne(VideoScript::class);
    }

    public function voice()
    {
        return $this->hasOne(VideoVoice::class);
    }

    public function subtitle()
    {
        return $this->hasOne(VideoSubtitle::class);
    }

    public function render()
    {
        return $this->hasOne(VideoRender::class);
    }

    public function youtubeUpload()
    {
        return $this->hasOne(YoutubeUpload::class);
    }
}
