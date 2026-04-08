<?php

namespace App\Service;

use App\Entity\Product;
use App\Model\ProductInput;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;

class ProductService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ProductRepository $productRepository,
    ) {
    }

    /**
     * @return Product[]
     */
    public function list(): array
    {
        return $this->productRepository->findAllOrderedByName();
    }

    public function create(ProductInput $input): Product
    {
        $product = (new Product())
            ->setName($input->name)
            ->setDescription($input->description)
            ->setPrice($input->price);

        $this->entityManager->persist($product);
        $this->entityManager->flush();

        return $product;
    }

    public function update(Product $product, ProductInput $input): Product
    {
        $product
            ->setName($input->name)
            ->setDescription($input->description)
            ->setPrice($input->price);

        $this->entityManager->flush();

        return $product;
    }

    public function delete(Product $product): void
    {
        $this->entityManager->remove($product);
        $this->entityManager->flush();
    }
}
