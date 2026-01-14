<?php

namespace App\Models;

use App\Traits\UUID;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YouTubeChannel extends Model
{
    use UUID, HasFactory;

    protected $table = 'youtube_channels';

    protected $fillable = [
        'user_id',
        'name',
        'youtube_channel_id',
        'access_token',
        'refresh_token',
        'token_expires_at',
        'default_language',
        'timezone',
        'is_active',
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke user (starterpack style)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function contentStrategies()
    {
        return $this->hasMany(ContentStrategy::class);
    }
}
