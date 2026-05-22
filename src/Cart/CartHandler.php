<?php

namespace App\Cart;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

final class CartHandler
{
    public function __construct(
        #[Autowire(service: SessionCart::class)]
        private readonly CartInterface $cart,
        private readonly ProductRepository $productRepository,
    ) {
    }

    public function addProduct(int $productId, int $quantity = 1): void
    {
        $product = $this->productRepository->find($productId);
        if ($product === null) {
            throw new \DomainException(sprintf('Product %d not found', $productId));
        }

        $this->cart->add(new CartItem($product->getId(), $quantity));
    }

    public function removeProduct(int $productId): void
    {
        $this->cart->remove($productId);
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        $this->cart->updateQuantity($productId, $quantity);
    }

    public function clear(): void
    {
        $this->cart->clear();
    }

    public function totalItems(): int
    {
        return $this->cart->count();
    }

    /**
     * Returns hydrated lines with product entity, unit price and subtotal.
     * @return list<array{product: Product, quantity: int, subtotal: float}>
     */
    public function getLines(): array
    {
        $items = $this->cart->all();
        if ($items === []) {
            return [];
        }

        $productIds = array_map(static fn(CartItem $i) => $i->productId, $items);
        $products = $this->productRepository->findBy(['id' => $productIds]);
        $productsById = [];
        foreach ($products as $product) {
            $productsById[$product->getId()] = $product;
        }

        $lines = [];
        foreach ($items as $item) {
            $product = $productsById[$item->productId] ?? null;
            if ($product === null) {
                $this->cart->remove($item->productId);
                continue;
            }
            $lines[] = [
                'product'  => $product,
                'quantity' => $item->quantity,
                'subtotal' => $product->getPriceAsFloat() * $item->quantity,
            ];
        }

        return $lines;
    }

    public function subtotal(): float
    {
        return array_sum(array_map(static fn(array $l) => $l['subtotal'], $this->getLines()));
    }
}
