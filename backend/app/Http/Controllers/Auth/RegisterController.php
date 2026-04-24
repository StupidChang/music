<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function register(Request $request): JsonResponse
    {
        try {
            $result = $this->authService->register($request->all());

            $response = response()->json([
                'success' => true,
                'message' => '註冊成功',
                'data' => [
                    'user' => $result['user'],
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
                'message' => '註冊失敗',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '註冊過程中發生錯誤'
            ], 500);
        }
    }
}