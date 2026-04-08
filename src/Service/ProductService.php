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
    // Xiao: Questo metodo si usa per ottenere la lista di tutti i prodotti del database e restituirla come array di oggetti Product chiamando il metodo findAllOrderedByName() del ProductRepository.
    public function list(): array
    {
        return $this->productRepository->findAllOrderedByName();
    }

    // Xiao: Questo metodo si usa per creare un nuovo prodotto nel database a partire dai dati forniti in un oggetto ProductInput.
    public function create(ProductInput $input): Product
    {
        $product = (new Product())
            ->setName($input->name)
            ->setDescription($input->description)
            ->setPrice($input->price);

        // Xiao: Si usa il metodo persist() dell'EntityManager per salvare il nuovo prodotto nel database
        $this->entityManager->persist($product);
        // Xiao: Si usa il metodo flush() dell'EntityManager per eseguire effettivamente la query di inserimento nel database.
        $this->entityManager->flush();

        return $product;
    }

    // Xiao: Questo metodo si usa per aggiornare un prodotto esistente nel database a partire dai dati forniti in un oggetto ProductInput.
    public function update(Product $product, ProductInput $input): Product
    {
        $product
            ->setName($input->name)
            ->setDescription($input->description)
            ->setPrice($input->price);

        $this->entityManager->flush();

        return $product;
    }

    // Xiao: Questo metodo si usa per eliminare un prodotto esistente dal database.
    public function delete(Product $product): void
    {
        $this->entityManager->remove($product);
        $this->entityManager->flush();
    }
}
