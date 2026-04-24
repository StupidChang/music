<?php

namespace App\Repositories;

use App\Models\Comment;

class CommentRepository
{
    public function create(array $data): Comment
    {
        return Comment::create($data);
    }

    public function findById(int $id): ?Comment
    {
        return Comment::with('user')->find($id);
    }

    public function incrementLikes(Comment $comment): void
    {
        $comment->increment('likes_count');
    }

    public function incrementDislikes(Comment $comment): void
    {
        $comment->increment('dislikes_count');
    }
}
