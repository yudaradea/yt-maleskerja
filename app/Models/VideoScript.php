<?php

namespace App\Models;

use App\Traits\UUID;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoScript extends Model
{
    use HasFactory, UUID;

    protected $table = 'video_scripts';

    protected $fillable = [
        'video_id',
        'content',
        'word_count',
        'estimated_duration',
    ];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}
