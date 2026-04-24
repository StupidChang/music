<?php

namespace App\Http\Controllers\News;

use App\Http\Controllers\Controller;
use App\Services\NewsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function __construct(
        private NewsService $newsService
    ) {}

    // GET /api/news
    public function index(Request $request): JsonResponse
    {
        $news = $this->newsService->getAll($request->only(
            'search', 'category', 'per_page'
        ));

        return response()->json(['success' => true, 'data' => $news]);
    }

    // GET /api/news/{id}
    public function show(int $id): JsonResponse
    {
        $news = $this->newsService->getById($id);

        if (!$news) {
            return response()->json(['success' => false, 'message' => '找不到消息'], 404);
        }

        return response()->json(['success' => true, 'data' => $news]);
    }
}
