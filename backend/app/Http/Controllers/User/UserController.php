<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $users = $this->userService->getUsers($request->all());

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users',
            'email'    => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'role'     => 'sometimes|in:musician,client',
        ]);

        $user = $this->userService->createUser($request->all());

        return response()->json([
            'success' => true,
            'message' => '會員註冊成功',
            'data' => $user
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => '會員不存在'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $id,
        ]);

        $user = $this->userService->updateUser($id, $request->all());

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => '會員不存在'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => '會員資料更新成功',
            'data' => $user
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->userService->deleteUser($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => '會員不存在'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => '會員刪除成功'
        ]);
    }

    public function showByUsername(string $username): JsonResponse
    {
        $user = User::where('username', $username)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => '使用者不存在'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    public function profile(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    }

    // GET /api/creators - 回傳音樂人列表（Mmatching 用）
    public function creators(Request $request): JsonResponse
    {
        $query = User::where('role', 'musician')
            ->withCount('tracks');

        // 支援搜尋
        if ($q = $request->get('q')) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('username', 'like', "%{$q}%")
                    ->orWhere('location', 'like', "%{$q}%");
            });
        }

        // 只顯示有作品的創作者（可選）
        if ($request->boolean('has_tracks', false)) {
            $query->has('tracks');
        }

        // 只顯示接案中
        if ($request->has('available')) {
            $query->where('available', $request->boolean('available'));
        }

        // 精選優先
        $creators = $query->orderByDesc('is_featured')
            ->orderByDesc('tracks_count')
            ->paginate($request->get('per_page', 20));

        return response()->json(['success' => true, 'data' => $creators]);
    }
}