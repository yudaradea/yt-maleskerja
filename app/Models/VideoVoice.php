<?php

namespace App\Models;

use App\Traits\UUID;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoVoice extends Model
{
    use HasFactory, UUID;

    protected $table = 'video_voices';

    protected $fillable = [
        'video_id',
        'provider',
        'voice_name',
        'audio_path',
        'duration',
    ];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}
