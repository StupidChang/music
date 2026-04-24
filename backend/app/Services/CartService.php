<?php

namespace App\Services;

use App\Models\Cart;
use App\Repositories\CartRepository;
use Illuminate\Database\Eloquent\Collection;

class CartService
{
    public function __construct(
        private CartRepository $cartRepository
    ) {}

    public function getUserCart(int $userId): Collection
    {
        return $this->cartRepository->getByUserId($userId);
    }

    public function addToCart(int $userId, array $data): Cart
    {
        // 檢查是否已存在相同商品
        $existingItem = $this->cartRepository->findByUserAndProduct(
            $userId,
            $data['product_id']
        );

        if ($existingItem) {
            // 如果已存在，增加數量
            $newQuantity = $existingItem->quantity + $data['quantity'];
            return $this->updateCartItem($userId, $existingItem->id, $newQuantity);
        }

        // 新增商品到購物車
        $cartData = array_merge($data, [
            'user_id' => $userId,
            'total_price' => $data['product_price'] * $data['quantity']
        ]);

        return $this->cartRepository->create($cartData);
    }

    public function updateCartItem(int $userId, int $cartId, int $quantity): ?Cart
    {
        $cartItem = $this->cartRepository->findByUserAndId($userId, $cartId);

        if (!$cartItem) {
            return null;
        }

        $updateData = [
            'quantity' => $quantity,
            'total_price' => $cartItem->product_price * $quantity
        ];

        return $this->cartRepository->update($cartId, $updateData);
    }

    public function removeFromCart(int $userId, int $cartId): bool
    {
        return $this->cartRepository->deleteByUserAndId($userId, $cartId);
    }

    public function clearCart(int $userId): bool
    {
        return $this->cartRepository->deleteByUserId($userId);
    }
}