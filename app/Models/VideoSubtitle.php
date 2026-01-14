<?php

namespace App\Models;

use App\Traits\UUID;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoSubtitle extends Model
{
    use HasFactory, UUID;

    protected $table = 'video_subtitles';

    protected $fillable = [
        'video_id',
        'subtitle_json',
        'subtitle_srt_path',
    ];

    protected $casts = [
        'subtitle_json' => 'array',
    ];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}
