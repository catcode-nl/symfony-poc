<?php

namespace App\DataFixtures;

use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        for ($x = 1; $x <= 13; $x++) {
            $product = new Product();
            $product->setName(sprintf('product %s', $x));
            $product->setSku(sprintf('product%s', $x));
            $product->setPrice(rand(100, 10000) / 100);

            $manager->persist($product);
        }

        $manager->flush();
    }
}
