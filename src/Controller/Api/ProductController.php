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
    // Xiao: Questo metodo si usa per ottenere la lista di tutti i prodotti del database e restituirla come risposta JSON chiamando il metodo list() del ProductService.
    public function list(): JsonResponse
    {
        // Xiao: Si usa array_map per trasformare ogni oggetto Product in un array associativo prima di restituire la risposta JSON.
        $products = array_map(
            fn (Product $product) => $this->trasformaInArray($product),
            // Xiao: Si usa il metodo list() del ProductService per ottenere tutti prodotti.
            $this->productService->list(), 
        );

        return $this->json($products);
    }

    #[Route('', name: 'api_products_create', methods: ['POST'])]
    // Xiao: Questo metodo si usa per creare un nuovo prodotto. 
    public function create(Request $request): JsonResponse
    {
        // Xiao: Si chiama il metodo costruisciRequest() per costruire un oggetto ProductInput a partire dal contenuto JSON della richiesta.
        $input = $this->costruisciRequest($request);
        // Xiao: Se il metodo costruisciRequest() restituisce una risposta JSON, significa che c'è stato un errore nella validazione del payload, quindi si restituisce direttamente quella risposta.
        if ($input instanceof JsonResponse) {
            return $input;
        }

        // Xiao: Se il payload è valido, si chiama il metodo create() del ProductService per creare un nuovo prodotto e poi si restituisce la rappresentazione JSON del prodotto appena creato.
        $product = $this->productService->create($input);

        return $this->json($this->trasformaInArray($product), Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_products_get', methods: ['GET'])]
    // Xiao: Questo metodo si usa per ottenere i dettagli di un prodotto specifico identificato dal suo ID.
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

    // Xiao: Questo metodo si occupa di costruire un oggetto ProductInput a partire dal contenuto JSON della richiesta. Se il payload non è valido o mancano campi obbligatori, restituisce una risposta JSON con un messaggio di errore e il codice di stato appropriato.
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

    // Xiao: Questo metodo trasforma un oggetto Product in un array associativo.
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
