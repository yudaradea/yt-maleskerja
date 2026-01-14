<?php

namespace App\Models;

use App\Traits\UUID;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoRender extends Model
{
    use HasFactory, UUID;

    protected $table = 'video_renders';

    protected $fillable = [
        'video_id',
        'video_path',
        'resolution',
        'fps',
        'duration',
    ];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}
