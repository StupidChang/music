<?php

namespace App\Services;

use App\Models\User;
use Laravel\Socialite\Contracts\User as GoogleUser;

class GoogleAuthService
{
    /**
     * 用 Google 回傳的使用者資料，找到或建立本站帳號，並發 Sanctum Token
     */
    public function findOrCreateUser(GoogleUser $googleUser): array
    {
        // 1. 先用 google_id 找（已經用過 Google 登入的使用者）
        $user = User::where('google_id', $googleUser->getId())->first();

        // 2. 沒找到就用 email 找（可能之前用一般方式註冊過）
        if (!$user) {
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // 把 google_id 綁定到既有帳號
                $user->update(['google_id' => $googleUser->getId()]);
            }
        }

        // 3. 完全沒有就建立新帳號
        if (!$user) {
            $user = User::create([
                'name'      => $googleUser->getName(),
                'email'     => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
                'password'  => null, // Google 登入不需要密碼
            ]);
        }

        // 4. 刪除舊 token，發新的 Sanctum Token
        $user->tokens()->delete();
        $token = $user->createToken('google-auth')->plainTextToken;

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }
}
