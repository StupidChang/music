<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TestController extends Controller
{
    public function hello(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => '測試成功！API 路徑正常運作',
            'data' => [
                'timestamp' => now()->toDateTimeString(),
                'status' => 'Laravel API 運作正常'
            ]
        ]);
    }

    public function ping(): JsonResponse
    {
        return response()->json([
            'status' => 'pong',
            'time' => time(),
            'server' => 'Laravel ' . app()->version()
        ]);
    }

    public function test(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => '收到請求',
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'headers' => $request->headers->all(),
            'data' => $request->all()
        ]);
    }

    public function authTest(Request $request): JsonResponse
    {
        $user = $request->user(); // 取得已認證的用戶
        
        return response()->json([
            'success' => true,
            'message' => '認證成功！您已通過 auth:sanctum 中介層',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at
            ],
            'token_info' => [
                'token_id' => $user->currentAccessToken()?->id,
                'token_name' => $user->currentAccessToken()?->name,
                'abilities' => $user->currentAccessToken()?->abilities
            ]
        ]);
    }
}
