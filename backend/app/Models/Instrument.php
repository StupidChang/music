<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Instrument extends Model
{
    protected $fillable = [
        'name', 'brand', 'category', 'description',
        'specs', 'image_url',
        'likes_count', 'bookmarks_count', 'comments_count', 'rating',
    ];

    protected $casts = [
        'specs'            => 'array',
        'likes_count'      => 'integer',
        'bookmarks_count'  => 'integer',
        'comments_count'   => 'integer',
        'rating'           => 'float',
    ];

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function likes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function bookmarks(): MorphMany
    {
        return $this->morphMany(Bookmark::class, 'bookmarkable');
    }
}
