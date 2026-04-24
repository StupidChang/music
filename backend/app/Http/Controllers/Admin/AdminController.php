<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * AdminController
 * 處理 Mmatching 後台管理相關 API
 * 所有路由都需要 auth:sanctum 中間件且使用者必須是管理員
 */
class AdminController extends Controller 
{
    // ==================== 使用者管理 ====================

    /**
     * GET /api/admin/users
     * 取得所有使用者列表（支援搜尋與篩選）
     */
    public function getUsers(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => '無權限'], 403);
        }

        $query = User::query();

        if ($search = $request->get('search')) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
        }

        if ($role = $request->get('role')) {
            $query->where('role', $role);
        }

        $users = $query->latest()->paginate($request->get('per_page', 20));

        return response()->json(['success' => true, 'data' => $users]);
    }

    /**
     * PUT /api/admin/users/{id}
     * 更新使用者資料（含 role, is_admin, is_featured）
     */
    public function updateUser(Request $request, int $id): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => '無權限'], 403);
        }

        $user = User::find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => '使用者不存在'], 404);
        }

        $request->validate([
            'role'        => 'sometimes|in:musician,client,admin',
            'is_admin'    => 'sometimes|boolean',
            'is_featured' => 'sometimes|boolean',
            'plan'        => 'sometimes|string',
        ]);

        $user->update($request->only(['role', 'is_admin', 'is_featured', 'plan', 'plan_type']));

        return response()->json([
            'success' => true,
            'message' => '使用者資料已更新',
            'data'    => $user->fresh()
        ]);
    }

    /**
     * DELETE /api/admin/users/{id}
     * 刪除使用者
     */
    public function deleteUser(Request $request, int $id): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => '無權限'], 403);
        }

        $user = User::find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => '使用者不存在'], 404);
        }

        // 不可刪除自己
        if ($user->id === $request->user()->id) {
            return response()->json(['success' => false, 'message' => '不可刪除自己的帳號'], 422);
        }

        $user->delete();
        return response()->json(['success' => true, 'message' => '使用者已刪除']);
    }

    // ==================== 精選音樂人 ====================

    /**
     * GET /api/admin/featured
     * 取得所有精選音樂人
     */
    public function getFeatured(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => '無權限'], 403);
        }

        $featured = User::where('is_featured', true)
            ->withCount('tracks')
            ->get();

        return response()->json(['success' => true, 'data' => $featured]);
    }

    /**
     * POST /api/admin/featured/{id}
     * 設定指定使用者為精選音樂人
     */
    public function setFeatured(Request $request, int $id): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => '無權限'], 403);
        }

        $user = User::find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => '使用者不存在'], 404);
        }

        $user->update(['is_featured' => true]);
        return response()->json(['success' => true, 'message' => '已設定為精選音樂人']);
    }

    /**
     * DELETE /api/admin/featured/{id}
     * 取消精選音樂人
     */
    public function removeFeatured(Request $request, int $id): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => '無權限'], 403);
        }

        $user = User::find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => '使用者不存在'], 404);
        }

        $user->update(['is_featured' => false]);
        return response()->json(['success' => true, 'message' => '已取消精選']);
    }

    // ==================== 消息管理 ====================

    /**
     * GET /api/admin/news
     * 取得所有消息（含草稿）
     */
    public function getNews(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => '無權限'], 403);
        }

        $news = News::latest()->paginate(20);
        return response()->json(['success' => true, 'data' => $news]);
    }

    /**
     * POST /api/admin/news
     * 新增消息
     */
    public function createNews(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => '無權限'], 403);
        }

        $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'summary'      => 'nullable|string',
            'category'     => 'required|in:網站公告,產品更新,社群活動',
            'image'        => 'nullable|string',
            'is_published' => 'sometimes|boolean',
        ]);

        $news = News::create([
            'title'        => $request->title,
            'content'      => $request->content,
            'summary'      => $request->summary,
            'category'     => $request->category,
            'image_url'    => $request->image,
            'published_at' => $request->boolean('is_published') ? now() : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => '消息已建立',
            'data'    => $news
        ], 201);
    }

    /**
     * PUT /api/admin/news/{id}
     * 更新消息
     */
    public function updateNews(Request $request, int $id): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => '無權限'], 403);
        }

        $news = News::find($id);
        if (!$news) {
            return response()->json(['success' => false, 'message' => '消息不存在'], 404);
        }

        $request->validate([
            'title'        => 'sometimes|string|max:255',
            'content'      => 'sometimes|string',
            'summary'      => 'nullable|string',
            'category'     => 'sometimes|in:網站公告,產品更新,社群活動',
            'image'        => 'nullable|string',
            'is_published' => 'sometimes|boolean',
        ]);

        $updateData = $request->only(['title', 'content', 'summary', 'category']);
        if ($request->has('image')) {
            $updateData['image_url'] = $request->image;
        }
        if ($request->has('is_published')) {
            $updateData['published_at'] = $request->boolean('is_published') ? (now()) : null;
        }

        $news->update($updateData);

        return response()->json([
            'success' => true,
            'message' => '消息已更新',
            'data'    => $news->fresh()
        ]);
    }

    /**
     * DELETE /api/admin/news/{id}
     * 刪除消息
     */
    public function deleteNews(Request $request, int $id): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => '無權限'], 403);
        }

        $news = News::find($id);
        if (!$news) {
            return response()->json(['success' => false, 'message' => '消息不存在'], 404);
        }

        $news->delete();
        return response()->json(['success' => true, 'message' => '消息已刪除']);
    }

    // ==================== 平台統計 ====================

    /**
     * GET /api/admin/stats
     * 取得平台統計數據
     */
    public function getStats(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => '無權限'], 403);
        }

        $stats = [
            'total_users'     => User::count(),
            'musicians'       => User::where('role', 'musician')->count(),
            'clients'         => User::where('role', 'client')->count(),
            'pro_members'     => User::where('plan_type', 'pro')->count(),
            'featured_count'  => User::where('is_featured', true)->count(),
            'total_news'      => News::count(),
            'published_news'  => News::whereNotNull('published_at')->count(),
        ];

        return response()->json(['success' => true, 'data' => $stats]);
    }
}
