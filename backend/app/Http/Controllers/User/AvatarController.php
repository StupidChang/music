<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\AvatarService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AvatarController extends Controller
{
    public function __construct(
        private AvatarService $avatarService
    ) {}

    /**
     * 上傳用戶頭像
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function upload(Request $request): JsonResponse
    {
        // 驗證請求
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 最大 5MB
        ], [
            'avatar.required' => '請選擇要上傳的頭像',
            'avatar.image' => '檔案必須是圖片',
            'avatar.mimes' => '只支援 jpeg, png, jpg, gif, webp 格式',
            'avatar.max' => '檔案大小不能超過 5MB',
        ]);

        $file = $request->file('avatar');

        // 驗證圖片尺寸
        if (!$this->avatarService->validateImageDimensions($file)) {
            return response()->json([
                'success' => false,
                'message' => '圖片尺寸過大，建議不超過 2000x2000 像素'
            ], 422);
        }

        try {
            $user = $request->user();
            $avatarUrl = $this->avatarService->uploadAvatar($user, $file);

            return response()->json([
                'success' => true,
                'message' => '頭像上傳成功',
                'data' => [
                    'avatar_url' => $avatarUrl
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('頭像上傳失敗: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => '頭像上傳失敗：' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 刪除用戶頭像
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function delete(Request $request): JsonResponse
    {
        try {
            $user = $request->user();

            if (!$user->avatar) {
                return response()->json([
                    'success' => false,
                    'message' => '您還沒有設定頭像'
                ], 404);
            }

            $deleted = $this->avatarService->deleteAvatar($user);

            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => '頭像已刪除'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => '刪除頭像失敗'
                ], 500);
            }
        } catch (\Exception $e) {
            \Log::error('刪除頭像失敗: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => '刪除頭像失敗：' . $e->getMessage()
            ], 500);
        }
    }
}
