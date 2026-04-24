<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title', 'summary', 'content',
        'category', 'image_url', 'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
