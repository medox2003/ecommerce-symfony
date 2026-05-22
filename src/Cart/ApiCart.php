<?php

namespace App\Cart;

final class ApiCart implements CartInterface
{
    public function add(CartItem $item): void
    {
        dd('ApiCart::add called', $item);
    }

    public function remove(int $productId): void
    {
        dd('ApiCart::remove called', $productId);
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        dd('ApiCart::updateQuantity called', $productId, $quantity);
    }

    public function clear(): void
    {
        dd('ApiCart::clear called');
    }

    public function all(): array
    {
        dd('ApiCart::all called');
    }

    public function count(): int
    {
        dd('ApiCart::count called');
    }
}
