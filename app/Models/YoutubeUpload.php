<?php

namespace App\Models;

use App\Traits\UUID;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YoutubeUpload extends Model
{
    use HasFactory, UUID;

    protected $table = 'youtube_uploads';

    protected $fillable = [
        'video_id',
        'youtube_video_id',
        'title',
        'description',
        'hashtags',
        'visibility',
        'uploaded_at',
    ];

    protected $casts = [
        'hashtags' => 'array',
        'uploaded_at' => 'datetime',
    ];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}
