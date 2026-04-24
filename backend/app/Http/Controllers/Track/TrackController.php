<?php

namespace App\Http\Controllers\Track;

use App\Http\Controllers\Controller;
use App\Services\TrackService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function __construct(
        private TrackService $trackService
    ) {}

    // GET /api/users/{id}/tracks
    public function index(int $userId): JsonResponse
    {
        $tracks = $this->trackService->getByUser($userId);
        return response()->json(['success' => true, 'data' => $tracks]);
    }

    // POST /api/tracks
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'audio'       => 'required|file|mimes:mp3,wav,ogg,flac|max:51200', // 50MB
            'cover'       => 'nullable|image|max:5120',
        ]);

        $track = $this->trackService->upload(
            $request->user()->id,
            $request->only('title', 'description'),
            $request->file('cover'),
            $request->file('audio'),
        );

        return response()->json(['success' => true, 'data' => $track], 201);
    }

    // DELETE /api/tracks/{id}
    public function destroy(Request $request, int $id): JsonResponse
    {
        $deleted = $this->trackService->delete($id, $request->user()->id);

        if (!$deleted) {
            return response()->json(['success' => false, 'message' => '刪除失敗或無權限'], 403);
        }

        return response()->json(['success' => true, 'message' => '刪除成功']);
    }
}
