<?php

namespace App\Http\Controllers\Instrument;

use App\Http\Controllers\Controller;
use App\Services\InstrumentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InstrumentController extends Controller
{
    public function __construct(
        private InstrumentService $instrumentService
    ) {}

    // GET /api/instruments
    public function index(Request $request): JsonResponse
    {
        $instruments = $this->instrumentService->getAll($request->only(
            'search', 'brand', 'category', 'per_page'
        ));

        return response()->json([
            'success' => true,
            'data'    => $instruments,
        ]);
    }

    // GET /api/instruments/{id}
    public function show(int $id): JsonResponse
    {
        $instrument = $this->instrumentService->getById($id);

        if (!$instrument) {
            return response()->json(['success' => false, 'message' => '找不到樂器'], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $instrument->load('comments.user'),
        ]);
    }

    // POST /api/instruments/{id}/like
    public function like(Request $request, int $id): JsonResponse
    {
        $result = $this->instrumentService->toggleLike($id, $request->user()->id);

        if (isset($result['error'])) {
            return response()->json(['success' => false, 'message' => $result['error']], 404);
        }

        return response()->json(['success' => true, 'data' => $result]);
    }

    // POST /api/instruments/{id}/bookmark
    public function bookmark(Request $request, int $id): JsonResponse
    {
        $result = $this->instrumentService->toggleBookmark($id, $request->user()->id);

        if (isset($result['error'])) {
            return response()->json(['success' => false, 'message' => $result['error']], 404);
        }

        return response()->json(['success' => true, 'data' => $result]);
    }

    // POST /api/instruments/{id}/comments
    public function comment(Request $request, int $id): JsonResponse
    {
        $request->validate(['content' => 'required|string|max:1000']);

        $result = $this->instrumentService->addComment($id, $request->user()->id, $request->content);

        if (isset($result['error'])) {
            return response()->json(['success' => false, 'message' => $result['error']], 404);
        }

        return response()->json(['success' => true, 'data' => $result], 201);
    }
}
