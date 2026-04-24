<?php

namespace App\Http\Controllers\Comment;

use App\Http\Controllers\Controller;
use App\Services\CommentService;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    public function __construct(
        private CommentService $commentService
    ) {}

    // PUT /api/comments/{id}/like
    public function like(int $id): JsonResponse
    {
        $result = $this->commentService->like($id);

        if (isset($result['error'])) {
            return response()->json(['success' => false, 'message' => $result['error']], 404);
        }

        return response()->json(['success' => true, 'data' => $result]);
    }

    // PUT /api/comments/{id}/dislike
    public function dislike(int $id): JsonResponse
    {
        $result = $this->commentService->dislike($id);

        if (isset($result['error'])) {
            return response()->json(['success' => false, 'message' => $result['error']], 404);
        }

        return response()->json(['success' => true, 'data' => $result]);
    }
}
