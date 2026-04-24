<?php

namespace App\Services;

use App\Repositories\CommentRepository;

class CommentService
{
    public function __construct(
        private CommentRepository $commentRepo,
    ) {}

    public function like(int $commentId): array
    {
        $comment = $this->commentRepo->findById($commentId);
        if (!$comment) return ['error' => '找不到評論'];

        $this->commentRepo->incrementLikes($comment);
        return ['likes_count' => $comment->fresh()->likes_count];
    }

    public function dislike(int $commentId): array
    {
        $comment = $this->commentRepo->findById($commentId);
        if (!$comment) return ['error' => '找不到評論'];

        $this->commentRepo->incrementDislikes($comment);
        return ['dislikes_count' => $comment->fresh()->dislikes_count];
    }
}
