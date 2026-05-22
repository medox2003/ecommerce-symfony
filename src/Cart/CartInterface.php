<?php

namespace App\Cart;

interface CartInterface
{
    public function add(CartItem $item): void;

    public function remove(int $productId): void;

    public function updateQuantity(int $productId, int $quantity): void;

    public function clear(): void;

    /** @return CartItem[] */
    public function all(): array;

    public function count(): int;
}
