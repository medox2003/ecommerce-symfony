<?php

namespace App\Cart;

final class CartItem
{
    public function __construct(
        public readonly int $productId,
        public int $quantity = 1,
    ) {
        if ($quantity < 1) {
            throw new \InvalidArgumentException('Quantity must be at least 1');
        }
    }
}
