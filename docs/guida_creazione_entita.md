# Guida Creazione Nuova Entità

Questa guida spiega come creare una nuova entità seguendo l'esempio di **Product**. Creeremo un'entità **Category** come esempio.

## 1. Creare l'Entity

Crea il file `src/Entity/Category.php`:

```php
<?php

namespace App\Entity;

use App\Repository\CategoryRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CategoryRepository::class)]
class Category
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    // Getter e Setter
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }
}
```

**Note importanti:**
- Annotazione `#[ORM\Entity]` con repositoryClass
- Proprietà `id` con GeneratedValue
- Colonne con tipi appropriati
- Getter/Setter per ogni proprietà

## 2. Creare il Repository

Crea `src/Repository/CategoryRepository.php`:

```php
<?php

namespace App\Repository;

use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Category>
 */
class CategoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Category::class);
    }

    /**
     * @return Category[]
     */
    public function findAllOrderedByName(): array
    {
        return $this->createQueryBuilder('c')
            ->orderBy('c.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
```

**Note:**
- Estende `ServiceEntityRepository`
- Costruttore con ManagerRegistry e classe Entity
- Metodo custom per ordinamento

## 3. Creare il Model Input

Crea `src/Model/CategoryInput.php`:

```php
<?php

namespace App\Model;

final class CategoryInput
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $description,
    ) {
    }
}
```

**Note:**
- Classe `final` con `readonly` properties
- Costruttore con tutti i campi richiesti

## 4. Creare il Service

Crea `src/Service/CategoryService.php`:

```php
<?php

namespace App\Service;

use App\Entity\Category;
use App\Model\CategoryInput;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;

class CategoryService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly CategoryRepository $categoryRepository,
    ) {
    }

    /**
     * @return Category[]
     */
    public function list(): array
    {
        return $this->categoryRepository->findAllOrderedByName();
    }

    public function create(CategoryInput $input): Category
    {
        $category = (new Category())
            ->setName($input->name)
            ->setDescription($input->description);

        $this->entityManager->persist($category);
        $this->entityManager->flush();

        return $category;
    }

    public function update(Category $category, CategoryInput $input): Category
    {
        $category
            ->setName($input->name)
            ->setDescription($input->description);

        $this->entityManager->flush();

        return $category;
    }

    public function delete(Category $category): void
    {
        $this->entityManager->remove($category);
        $this->entityManager->flush();
    }
}
```

**Note:**
- Injection di EntityManager e Repository
- Metodi CRUD completi
- Flush dopo persist/remove

## 5. Creare il Controller API

Crea `src/Controller/Api/CategoryController.php`:

```php
<?php

namespace App\Controller\Api;

use App\Entity\Category;
use App\Model\CategoryInput;
use App\Service\CategoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/categories')]
class CategoryController extends AbstractController
{
    public function __construct(private readonly CategoryService $categoryService)
    {
    }

    #[Route('', name: 'api_categories_list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $categories = array_map(
            fn (Category $category) => $this->normalize($category),
            $this->categoryService->list(),
        );

        return $this->json($categories);
    }

    #[Route('', name: 'api_categories_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $input = $this->buildInput($request);
        if ($input instanceof JsonResponse) {
            return $input;
        }

        $category = $this->categoryService->create($input);

        return $this->json($this->normalize($category), Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_categories_get', methods: ['GET'])]
    public function getById(Category $category): JsonResponse
    {
        return $this->json($this->normalize($category));
    }

    #[Route('/{id}', name: 'api_categories_update', methods: ['PUT', 'PATCH'])]
    public function update(Category $category, Request $request): JsonResponse
    {
        $input = $this->buildInput($request);
        if ($input instanceof JsonResponse) {
            return $input;
        }

        $updated = $this->categoryService->update($category, $input);

        return $this->json($this->normalize($updated));
    }

    #[Route('/{id}', name: 'api_categories_delete', methods: ['DELETE'])]
    public function delete(Category $category): JsonResponse
    {
        $this->categoryService->delete($category);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }

    private function buildInput(Request $request): CategoryInput|JsonResponse
    {
        $payload = json_decode($request->getContent(), true);
        if (!is_array($payload)) {
            return $this->json(['error' => 'Invalid JSON payload'], Response::HTTP_BAD_REQUEST);
        }

        $name = isset($payload['name']) ? trim((string) $payload['name']) : '';
        $description = array_key_exists('description', $payload) ? (string) $payload['description'] : null;

        if ($name === '') {
            return $this->json(
                ['error' => 'Field "name" is required'],
                Response::HTTP_UNPROCESSABLE_ENTITY,
            );
        }

        return new CategoryInput($name, $description);
    }

    private function normalize(Category $category): array
    {
        return [
            'id' => $category->getId(),
            'name' => $category->getName(),
            'description' => $category->getDescription(),
        ];
    }
}
```

**Note:**
- Route base `/api/categories`
- Param converter per `Category $category`
- Metodi privati per validazione input e normalizzazione output

## 6. Aggiornare il Database

Dopo aver creato i file, aggiorna lo schema del database:

```bash
make schema
```

Questo comando crea la tabella `category` nel database.

## 7. Creare i Test

Crea `tests/Service/CategoryServiceTest.php`:

```php
<?php

namespace App\Tests\Service;

use App\Entity\Category;
use App\Model\CategoryInput;
use App\Repository\CategoryRepository;
use App\Service\CategoryService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

class CategoryServiceTest extends TestCase
{
    public function testCreateReturnsCategoryEntity(): void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $repository = $this->createMock(CategoryRepository::class);

        $entityManager->expects(self::once())->method('persist');
        $entityManager->expects(self::once())->method('flush');

        $service = new CategoryService($entityManager, $repository);
        $category = $service->create(new CategoryInput('Test Category', 'Description'));

        self::assertInstanceOf(Category::class, $category);
        self::assertSame('Test Category', $category->getName());
        self::assertSame('Description', $category->getDescription());
    }
}
```

**Note:**
- Mock di EntityManager e Repository
- Test del metodo create
- Assert su tipo e valori

## 8. Testare l'API

Avvia l'applicazione:

```bash
make up
```

Testa gli endpoint:

```bash
# Crea categoria
curl -X POST http://localhost:8000/api/categories \
  -H "Content-Type: application/json" \
  -d '{"name":"Elettronica","description":"Prodotti elettronici"}'

# Lista categorie
curl http://localhost:8000/api/categories

# Ottieni categoria specifica
curl http://localhost:8000/api/categories/1

# Aggiorna categoria
curl -X PUT http://localhost:8000/api/categories/1 \
  -H "Content-Type: application/json" \
  -d '{"name":"Elettronica Pro","description":"Prodotti elettronici avanzati"}'

# Elimina categoria
curl -X DELETE http://localhost:8000/api/categories/1
```

## 9. Eseguire i Test

```bash
make test
```

## Riepilogo

Per creare una nuova entità hai bisogno di:

1. **Entity** - Classe con annotazioni Doctrine
2. **Repository** - Per query al database
3. **Model Input** - DTO per input
4. **Service** - Logica di business
5. **Controller API** - Endpoint REST
6. **Aggiornamento DB** - Schema update
7. **Test** - Unit test per il service

Questo approccio mantiene il codice organizzato, testabile e scalabile.