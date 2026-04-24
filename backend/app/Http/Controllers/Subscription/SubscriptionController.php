<?php

namespace App\Http\Controllers\Subscription;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SubscriptionController extends Controller
{
    /**
     * 升級會員方案
     */
    public function upgrade(Request $request): JsonResponse
    {
        $request->validate([
            'plan' => 'required|string|in:premium,professional,premium-yearly,professional-yearly',
            'payment_data' => 'required|array',
            'payment_data.cardNumber' => 'required|string',
            'payment_data.expiry' => 'required|string',
            'payment_data.cvv' => 'required|string',
            'payment_data.cardName' => 'required|string',
        ]);

        try {
            $user = $request->user();
            $planType = $request->plan;

            // 方案名稱映射
            $planNames = [
                'premium' => '高級會員',
                'professional' => '專業會員',
                'premium-yearly' => '高級會員 (年度)',
                'professional-yearly' => '專業會員 (年度)'
            ];

            // 方案價格映射（用於記錄）
            $planPrices = [
                'premium' => 299,
                'professional' => 599,
                'premium-yearly' => 2990,
                'professional-yearly' => 5990
            ];

            // 計算訂閱結束日期
            $isYearly = str_contains($planType, 'yearly');
            $subscriptionEndsAt = now()->add($isYearly ? '1 year' : '1 month');

            // 更新用戶方案
            $user->update([
                'plan' => $planNames[$planType] ?? '高級會員',
                'plan_type' => $planType,
            ]);

            // TODO: 在這裡可以整合真實的支付系統
            // - 呼叫支付閘道 API
            // - 建立訂單記錄
            // - 儲存交易記錄

            return response()->json([
                'success' => true,
                'message' => '付款成功！歡迎成為我們的付費會員！',
                'data' => [
                    'user' => $user->fresh(),
                    'plan' => $planNames[$planType],
                    'plan_type' => $planType,
                    'subscription_ends_at' => $subscriptionEndsAt->format('Y-m-d'),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '升級失敗，請稍後再試',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * 取得當前用戶的訂閱資訊
     */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'plan' => $user->plan,
                'plan_type' => $user->plan_type,
            ]
        ]);
    }

    /**
     * 取消訂閱
     */
    public function cancel(Request $request): JsonResponse
    {
        try {
            $user = $request->user();

            // 將用戶降級為免費方案
            $user->update([
                'plan' => '免費會員',
                'plan_type' => 'free',
            ]);

            return response()->json([
                'success' => true,
                'message' => '已成功取消訂閱',
                'data' => [
                    'user' => $user->fresh()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '取消訂閱失敗，請稍後再試'
            ], 500);
        }
    }
}
