<?php

namespace App\Controller\Api\Cart;

use App\Entity\Cart;
use App\Entity\Item;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class AddController extends AbstractController
{
    #[Route('/api/cart/add', name: 'app_api_cart_add', methods: ['POST'])]
    public function index(
        Request $request,
        EntityManagerInterface $entityManager
    ): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true);

        $item = $this->createCartItem($entityManager, $requestData);

        if (is_string($item)) {
            return $this->json([
                'success' => false,
                'error_message' => $item
            ]);
        }


        $entityManager->persist($item);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Item added to cart'
        ]);
    }

    protected function createCartItem(EntityManagerInterface $entityManager, array $requestData): Item|string
    {
        $qty = $requestData['qty'] ?? null;
        if (!($qty > 0)) {
            return 'Given \'qty\' is not greater than 0';
        }

        $productId = $requestData['product_id'] ?? null;
        $product = $entityManager->getRepository(Product::class)->find($productId);
        if (!$product) {
            return sprintf('No product found with id %s', $productId);
        }

        $cartId = $requestData['cart_id'] ?? null;
        if (!$cartId) {
            return 'No cart id given';
        }

        $cart = $entityManager->getRepository(Cart::class)->findOneBy(['identity' => $cartId]);
        if (!$cart) {
            // When cart does not exist, create it
            $cart = new Cart();
            $cart->setIdentity($cartId);

            $entityManager->persist($cart);
        }

        $item = $entityManager->getRepository(Item::class)->findOneBy([
            'cart' => $cart,
            'product' => $product
        ]);
        if (!$item) {
            // Create a new item, start with quantity 0
            $item = new Item();
            $item->setCart($cart);
            $item->setProduct($product);
            $item->setQuantity(0);
        }
        
        $item->setQuantity($item->getQuantity() + $qty);

        return $item;
    }
}
