<?php

namespace App\Controller;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'app_profile', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function index(): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        $orders = [
            ['ref' => 'ORD-2024-001', 'date' => 'February 10, 2024', 'items' => 'Wireless Headphones, Bluetooth Speaker', 'total' => 139.98, 'status' => 'Delivered',  'statusBadge' => 'success'],
            ['ref' => 'ORD-2024-002', 'date' => 'February 5, 2024',  'items' => 'Classic Leather Jacket',                 'total' => 149.99, 'status' => 'In Transit', 'statusBadge' => 'info'],
            ['ref' => 'ORD-2024-003', 'date' => 'January 28, 2024',  'items' => 'Yoga Mat, Smart Plant Sensor',           'total' => 64.98,  'status' => 'Processing', 'statusBadge' => 'warning'],
        ];

        return $this->render('profile/index.html.twig', [
            'user'   => $user,
            'orders' => $orders,
        ]);
    }
}
