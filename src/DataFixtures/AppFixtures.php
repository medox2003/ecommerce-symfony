<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categoriesData = [
            'electronics' => ['Electronics',     'Headphones, speakers, gadgets and more',     'primary'],
            'fashion'     => ['Fashion',         'Clothing, accessories and footwear',         'warning'],
            'home-garden' => ['Home & Garden',   'Furniture, decor and gardening tools',       'success'],
            'sports'      => ['Sports & Fitness','Workout gear, yoga mats and equipment',      'info'],
            'books'       => ['Books',           'Fiction, non-fiction and educational',       'danger'],
            'beauty'      => ['Beauty & Health', 'Skincare, cosmetics and wellness',           'secondary'],
            'toys'        => ['Toys & Games',    'Fun for kids and family entertainment',      'primary'],
            'automotive'  => ['Automotive',      'Car accessories and maintenance tools',      'dark'],
            'pets'        => ['Pet Supplies',    'Food, toys and accessories for pets',        'warning'],
        ];

        $categories = [];
        foreach ($categoriesData as $slug => [$name, $description, $badge]) {
            $category = (new Category())
                ->setName($name)
                ->setSlug($slug)
                ->setDescription($description)
                ->setBadge($badge);
            $manager->persist($category);
            $categories[$slug] = $category;
        }

        $productsData = [
            ['Wireless Headphones',   '79.99',  'electronics', 'WH-2024-001', 'item.png',  'Premium sound quality with active noise cancellation and 30h battery.'],
            ['Bluetooth Speaker',     '59.99',  'electronics', 'BTS-2024-005','item.png',  'Portable Bluetooth speaker with deep bass and 12h battery.'],
            ['Smartphone Stand',      '19.99',  'electronics', 'SS-2024-007', 'mouse.png', 'Adjustable aluminum smartphone and tablet stand.'],
            ['USB-C Cable 2m',        '12.99',  'electronics', 'USC-2024-008','mouse.png', 'High-speed USB-C charging cable with braided nylon.'],
            ['Wireless Mouse',        '29.99',  'electronics', 'WM-2024-009', 'mouse.png', 'Ergonomic wireless mouse with silent buttons.'],
            ['Mechanical Keyboard',   '89.99',  'electronics', 'MK-2024-010', 'mouse.png', 'RGB mechanical keyboard with hot-swappable switches.'],
            ['Webcam HD 1080p',       '49.99',  'electronics', 'WC-2024-011', 'mouse.png', 'Full HD webcam with auto-focus and noise-cancelling mic.'],
            ['Power Bank 20000mAh',   '39.99',  'electronics', 'PB-2024-012', 'mouse.png', '20000mAh power bank with fast charging.'],
            ['Smart Watch Pro',       '199.99', 'electronics', 'SW-2024-013', 'mouse.png', 'Fitness tracker, heart-rate monitor, GPS, 7-day battery.'],
            ['Classic Leather Jacket','149.99', 'fashion',     'CLJ-2024-002','item.png',  'Timeless leather jacket made from premium full-grain leather.'],
            ['Smart Plant Sensor',    '34.99',  'home-garden', 'SPS-2024-003','item.png',  'Monitor soil moisture, temperature and light from your phone.'],
            ['Yoga Mat Premium',      '29.99',  'sports',      'YMP-2024-004','item.png',  'Non-slip, eco-friendly yoga mat with extra cushioning.'],
            ['Web Development Guide', '24.99',  'books',       'BK-2024-006', 'item.png',  'A comprehensive guide for modern web developers.'],
        ];

        foreach ($productsData as [$name, $price, $catSlug, $sku, $image, $description]) {
            $product = (new Product())
                ->setName($name)
                ->setPrice($price)
                ->setSku($sku)
                ->setImage($image)
                ->setStock(50)
                ->setDescription($description)
                ->setCategory($categories[$catSlug]);
            $manager->persist($product);
        }

        $manager->flush();
    }
}
