<?php

namespace App\Repositories;

use App\Models\Cart;
use Illuminate\Database\Eloquent\Collection;

class CartRepository
{
    public function getByUserId(int $userId): Collection
    {
        return Cart::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByUserAndProduct(int $userId, int $productId): ?Cart
    {
        return Cart::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();
    }

    public function findByUserAndId(int $userId, int $cartId): ?Cart
    {
        return Cart::where('user_id', $userId)
            ->where('id', $cartId)
            ->first();
    }

    public function create(array $data): Cart
    {
        return Cart::create($data);
    }

    public function update(int $cartId, array $data): ?Cart
    {
        $cart = Cart::find($cartId);
        
        if (!$cart) {
            return null;
        }

        $cart->update($data);
        return $cart->fresh();
    }

    public function deleteByUserAndId(int $userId, int $cartId): bool
    {
        return Cart::where('user_id', $userId)
            ->where('id', $cartId)
            ->delete() > 0;
    }

    public function deleteByUserId(int $userId): bool
    {
        return Cart::where('user_id', $userId)->delete() > 0;
    }
}