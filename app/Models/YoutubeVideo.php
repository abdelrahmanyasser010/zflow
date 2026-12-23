<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YoutubeVideo extends Model
{
    protected $fillable = ['video_id', 'title', 'description', 'thumbnail', 'published_at'];

    protected $casts = ['published_at' => 'datetime'];
}
