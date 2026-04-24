<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        try {
            $result = $this->authService->login(
                $request->email,
                $request->password
            );

            $response = response()->json([
                'success' => true,
                'message' => '登入成功',
                'data' => [
                    'user' => $result['user'],
                    'token' => $result['token'],
                    'token_type' => $result['token_type']
                ]
            ]);

            // 設定 HttpOnly cookie 儲存 token
            $response->withCookie(cookie(
                'auth_token',
                $result['token'],
                60 * 24 * 7, // 7 天
                '/',
                null,
                true, // secure (HTTPS)
                true, // httpOnly
                false,
                'Strict' // SameSite
            ));

            return $response;

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => '登入失敗',
                'errors' => $e->errors()
            ], 401);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());

        $response = response()->json([
            'success' => true,
            'message' => '登出成功'
        ]);

        // 清除 HttpOnly cookie
        $response->withCookie(cookie()->forget('authToken'));

        return $response;
    }

    public function refresh(Request $request): JsonResponse
    {
        try {
            $result = $this->authService->refresh($request->user());

            return response()->json([
                'success' => true,
                'message' => 'Token 更新成功',
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Token 更新失敗'
            ], 401);
        }
    }
}