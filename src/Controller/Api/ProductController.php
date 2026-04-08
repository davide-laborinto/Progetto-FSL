<?php

namespace App\Controller\Api;

use App\Entity\Product;
use App\Model\ProductInput;
use App\Service\ProductService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/products')]
class ProductController extends AbstractController
{
    public function __construct(private readonly ProductService $productService)
    {
    }

    #[Route('', name: 'api_products_list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $products = array_map(
            fn (Product $product) => $this->trasformaInArray($product),
            $this->productService->list(),
        );

        return $this->json($products);
    }

    #[Route('', name: 'api_products_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $input = $this->costruisciRequest($request);
        if ($input instanceof JsonResponse) {
            return $input;
        }

        $product = $this->productService->create($input);

        return $this->json($this->trasformaInArray($product), Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_products_get', methods: ['GET'])]
    public function getById(Product $product): JsonResponse
    {
        return $this->json($this->trasformaInArray($product));
    }

    #[Route('/{id}', name: 'api_products_update', methods: ['PUT', 'PATCH'])]
    public function update(Product $product, Request $request): JsonResponse
    {
        $input = $this->costruisciRequest($request);
        if ($input instanceof JsonResponse) {
            return $input;
        }

        $updated = $this->productService->update($product, $input);

        return $this->json($this->trasformaInArray($updated));
    }

    #[Route('/{id}', name: 'api_products_delete', methods: ['DELETE'])]
    public function delete(Product $product): JsonResponse
    {
        $this->productService->delete($product);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }

    private function costruisciRequest(Request $request): ProductInput|JsonResponse
    {
        $payload = json_decode($request->getContent(), true);
        if (!is_array($payload)) {
            return $this->json(['error' => 'Invalid JSON payload'], Response::HTTP_BAD_REQUEST);
        }

        $name = isset($payload['name']) ? trim((string) $payload['name']) : '';
        $description = array_key_exists('description', $payload) ? (string) $payload['description'] : null;
        $price = $payload['price'] ?? null;

        if ($name === '' || !is_numeric($price)) {
            return $this->json(
                ['error' => 'Fields "name" and numeric "price" are required'],
                Response::HTTP_UNPROCESSABLE_ENTITY,
            );
        }

        return new ProductInput($name, $description, (float) $price);
    }

    private function trasformaInArray(Product $product): array
    {
        return [
            'id' => $product->getId(),
            'name' => $product->getName(),
            'description' => $product->getDescription(),
            'price' => $product->getPrice(),
        ];
    }
}
