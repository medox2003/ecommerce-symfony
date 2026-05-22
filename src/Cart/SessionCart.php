<?php

namespace App\Cart;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

final class SessionCart implements CartInterface
{
    private const SESSION_KEY = 'cart.items';

    public function __construct(private readonly RequestStack $requestStack)
    {
    }

    public function add(CartItem $item): void
    {
        $items = $this->load();

        if (isset($items[$item->productId])) {
            $items[$item->productId]->quantity += $item->quantity;
        } else {
            $items[$item->productId] = $item;
        }

        $this->save($items);
    }

    public function remove(int $productId): void
    {
        $items = $this->load();
        unset($items[$productId]);
        $this->save($items);
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        if ($quantity < 1) {
            $this->remove($productId);
            return;
        }

        $items = $this->load();
        if (isset($items[$productId])) {
            $items[$productId]->quantity = $quantity;
            $this->save($items);
        }
    }

    public function clear(): void
    {
        $this->session()->remove(self::SESSION_KEY);
    }

    public function all(): array
    {
        return array_values($this->load());
    }

    public function count(): int
    {
        return array_sum(array_map(static fn(CartItem $i) => $i->quantity, $this->load()));
    }

    /** @return array<int, CartItem> */
    private function load(): array
    {
        return $this->session()->get(self::SESSION_KEY, []);
    }

    /** @param array<int, CartItem> $items */
    private function save(array $items): void
    {
        $this->session()->set(self::SESSION_KEY, $items);
    }

    private function session(): SessionInterface
    {
        return $this->requestStack->getSession();
    }
}
