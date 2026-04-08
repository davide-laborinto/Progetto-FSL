<?php

namespace App\Tests\Service;

use App\Entity\Product;
use App\Model\ProductInput;
use App\Repository\ProductRepository;
use App\Service\ProductService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

class ProductServiceTest extends TestCase
{
    public function testDovrebbeCreareProductEntity(): void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $repository = $this->createMock(ProductRepository::class);

        $entityManager->expects(self::once())->method('persist');
        $entityManager->expects(self::once())->method('flush');

        $service = new ProductService($entityManager, $repository);
        $product = $service->create(new ProductInput('Test', 'Description', 19.99));

        self::assertInstanceOf(Product::class, $product);
        self::assertSame('Test', $product->getName());
        self::assertSame(19.99, $product->getPrice());
    }
}
