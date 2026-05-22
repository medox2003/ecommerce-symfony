<?php

namespace App\Controller;

use App\Cart\CartHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CartController extends AbstractController
{
    public function __construct(private readonly CartHandler $cartHandler)
    {
    }

    #[Route('/cart', name: 'app_cart', methods: ['GET'])]
    public function index(): Response
    {
        $lines    = $this->cartHandler->getLines();
        $subtotal = $this->cartHandler->subtotal();
        $shipping = $lines === [] ? 0.0 : 10.0;
        $tax      = round($subtotal * 0.082, 2);
        $total    = $subtotal + $shipping + $tax;

        return $this->render('cart/index.html.twig', [
            'lines'    => $lines,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'tax'      => $tax,
            'total'    => $total,
        ]);
    }

    #[Route('/cart/add/{id}', name: 'app_cart_add', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function add(int $id, Request $request): Response
    {
        $quantity = max(1, (int) $request->request->get('quantity', 1));
        $this->cartHandler->addProduct($id, $quantity);
        $this->addFlash('success', 'Product added to cart');

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function remove(int $id): Response
    {
        $this->cartHandler->removeProduct($id);
        $this->addFlash('info', 'Item removed from cart');

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/clear', name: 'app_cart_clear', methods: ['POST'])]
    public function clear(): Response
    {
        $this->cartHandler->clear();
        $this->addFlash('info', 'Cart cleared');

        return $this->redirectToRoute('app_cart');
    }
}
