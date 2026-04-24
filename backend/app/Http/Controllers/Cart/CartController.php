<?php

namespace App\Http\Controllers\Cart;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    public function __construct(
        private CartService $cartService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $cartItems = $this->cartService->getUserCart($request->user()->id);

        return response()->json([
            'success' => true,
            'data' => [
                'items' => $cartItems,
                'total' => $cartItems->sum('total_price'),
                'count' => $cartItems->sum('quantity')
            ]
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|integer',
            'product_name' => 'required|string|max:255',
            'product_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = $this->cartService->addToCart(
            $request->user()->id,
            $request->all()
        );

        return response()->json([
            'success' => true,
            'message' => '商品已加入購物車',
            'data' => $cartItem
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = $this->cartService->updateCartItem(
            $request->user()->id,
            $id,
            $request->quantity
        );

        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => '購物車項目不存在'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => '購物車更新成功',
            'data' => $cartItem
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $deleted = $this->cartService->removeFromCart(
            $request->user()->id,
            $id
        );

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => '購物車項目不存在'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => '商品已從購物車移除'
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        $this->cartService->clearCart($request->user()->id);

        return response()->json([
            'success' => true,
            'message' => '購物車已清空'
        ]);
    }
}