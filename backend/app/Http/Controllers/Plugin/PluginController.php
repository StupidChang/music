<?php

namespace App\Http\Controllers\Plugin;

use App\Http\Controllers\Controller;
use App\Services\PluginService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PluginController extends Controller
{
    public function __construct(
        private PluginService $pluginService
    ) {}

    // GET /api/plugins
    public function index(Request $request): JsonResponse
    {
        $plugins = $this->pluginService->getAll($request->only(
            'search', 'brand', 'category', 'per_page'
        ));

        return response()->json([
            'success' => true,
            'data'    => $plugins,
        ]);
    }

    // GET /api/plugins/{id}
    public function show(int $id): JsonResponse
    {
        $plugin = $this->pluginService->getById($id);

        if (!$plugin) {
            return response()->json(['success' => false, 'message' => '找不到音源'], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $plugin->load('comments.user'),
        ]);
    }

    // POST /api/plugins/{id}/like
    public function like(Request $request, int $id): JsonResponse
    {
        $result = $this->pluginService->toggleLike($id, $request->user()->id);

        if (isset($result['error'])) {
            return response()->json(['success' => false, 'message' => $result['error']], 404);
        }

        return response()->json(['success' => true, 'data' => $result]);
    }

    // POST /api/plugins/{id}/bookmark
    public function bookmark(Request $request, int $id): JsonResponse
    {
        $result = $this->pluginService->toggleBookmark($id, $request->user()->id);

        if (isset($result['error'])) {
            return response()->json(['success' => false, 'message' => $result['error']], 404);
        }

        return response()->json(['success' => true, 'data' => $result]);
    }

    // POST /api/plugins/{id}/comments
    public function comment(Request $request, int $id): JsonResponse
    {
        $request->validate(['content' => 'required|string|max:1000']);

        $result = $this->pluginService->addComment($id, $request->user()->id, $request->content);

        if (isset($result['error'])) {
            return response()->json(['success' => false, 'message' => $result['error']], 404);
        }

        return response()->json(['success' => true, 'data' => $result], 201);
    }
}
