<?php

namespace App\Controller\Api;

use App\Entity\Cart;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

final class CartsController extends AbstractController
{
    #[Route('/api/carts', name: 'app_api_carts')]
    public function index(EntityManagerInterface $entityManager, SerializerInterface $serializer): JsonResponse
    {
        $carts = $entityManager->getRepository(Cart::class)->findAll();

        // As this is just debugging/testing code, doing it the easy way for now
        return $this->json(json_decode($serializer->serialize(
            $carts,
            'json',
            [
                'circular_reference_handler' => function ($object) {
                    return $object->getId();
                }
            ]
        )));
    }
}
