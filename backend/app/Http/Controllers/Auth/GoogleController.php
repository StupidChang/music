<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\GoogleAuthService;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\RedirectResponse;

class GoogleController extends Controller
{
    public function __construct(
        private GoogleAuthService $googleAuthService
    ) {}

    /**
     * GET /api/auth/google
     * 前端點「Google 登入」後導向這裡，再轉到 Google 授權頁面
     */
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')
            ->stateless()           // API 模式不用 session 存 state
            ->scopes(['email', 'profile'])
            ->redirect();
    }

    /**
     * GET /api/auth/google/callback
     * Google 授權完後跳回這裡
     */
    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $result = $this->googleAuthService->findOrCreateUser($googleUser);

            // 把 token 帶回前端（Vue 讀取 URL 參數後儲存）
            $frontendUrl = env('FRONTEND_URL', 'http://localhost:3000');

            return redirect("{$frontendUrl}/auth/callback?token={$result['token']}");

        } catch (\Exception $e) {
            $frontendUrl = env('FRONTEND_URL', 'http://localhost:3000');

            return redirect("{$frontendUrl}/auth/callback?error=google_login_failed");
        }
    }
}
