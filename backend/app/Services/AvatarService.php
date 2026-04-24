<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AvatarService
{
    /**
     * 上傳用戶頭像到 R2
     *
     * @param User $user
     * @param UploadedFile $file
     * @return string 返回頭像 URL
     */
    public function uploadAvatar(User $user, UploadedFile $file): string
    {
        // 刪除舊頭像
        if ($user->avatar) {
            $this->deleteAvatar($user);
        }

        // 生成唯一檔名
        $fileName = $this->generateFileName($user->id, $file->extension());

        // 上傳到 R2
        $path = Storage::disk('r2')->putFileAs(
            'avatars',
            $file,
            $fileName,
            'public'
        );

        // 取得完整 URL
        $url = Storage::disk('r2')->url($path);

        // 更新用戶頭像
        $user->update(['avatar' => $url]);

        return $url;
    }

    /**
     * 刪除用戶頭像
     *
     * @param User $user
     * @return bool
     */
    public function deleteAvatar(User $user): bool
    {
        if (!$user->avatar) {
            return false;
        }

        try {
            // 從 URL 提取路徑
            $path = $this->extractPathFromUrl($user->avatar);

            // 從 R2 刪除檔案
            if ($path && Storage::disk('r2')->exists($path)) {
                Storage::disk('r2')->delete($path);
            }

            // 清空資料庫中的頭像欄位
            $user->update(['avatar' => null]);

            return true;
        } catch (\Exception $e) {
            \Log::error('刪除頭像失敗: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * 生成唯一檔名
     *
     * @param int $userId
     * @param string $extension
     * @return string
     */
    private function generateFileName(int $userId, string $extension): string
    {
        return sprintf(
            'user_%d_%s.%s',
            $userId,
            Str::random(10),
            $extension
        );
    }

    /**
     * 從完整 URL 提取檔案路徑
     *
     * @param string $url
     * @return string|null
     */
    private function extractPathFromUrl(string $url): ?string
    {
        // 解析 URL
        $parsedUrl = parse_url($url);

        if (!isset($parsedUrl['path'])) {
            return null;
        }

        // 移除開頭的 /
        $path = ltrim($parsedUrl['path'], '/');

        return $path;
    }

    /**
     * 驗證圖片尺寸
     *
     * @param UploadedFile $file
     * @param int $maxWidth
     * @param int $maxHeight
     * @return bool
     */
    public function validateImageDimensions(UploadedFile $file, int $maxWidth = 2000, int $maxHeight = 2000): bool
    {
        try {
            $imageSize = getimagesize($file->getRealPath());

            if (!$imageSize) {
                return false;
            }

            [$width, $height] = $imageSize;

            return $width <= $maxWidth && $height <= $maxHeight;
        } catch (\Exception $e) {
            return false;
        }
    }
}
