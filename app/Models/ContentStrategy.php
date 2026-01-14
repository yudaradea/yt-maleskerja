<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\UUID;

class ContentStrategy extends Model
{
    use HasFactory, UUID;

    protected $fillable = [
        'youtube_channel_id',
        'name',
        'video_type',
        'aspect_ratio',
        'min_duration',
        'max_duration',
        'uploads_per_day',
        'upload_interval',
        'language',
        'voice_style',
        'subtitle_style',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke YouTube Channel
     */
    public function youtubeChannel()
    {
        return $this->belongsTo(YouTubeChannel::class);
    }

    public function videos()
    {
        return $this->hasMany(Video::class);
    }
}
