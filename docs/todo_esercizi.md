# Todo Esercizi - Guida Pratica Sviluppo

Questa guida contiene esercizi pratici per imparare a sviluppare nuove funzionalità nell'applicazione Symfony. Ogni esercizio è numerato in ordine logico e include istruzioni dettagliate.

## Preparazione Ambiente

Prima di iniziare gli esercizi, assicurati che l'ambiente sia funzionante:

```bash
# Avvia i container
make up

# Crea lo schema del database per Product
make schema

# Verifica che l'API funzioni
curl http://localhost:8000/api/products
```

## Esercizio 1: Creare l'Entità Category

**Obiettivo:** Creare una nuova entità Category con campi name e description.

**Passi:**
1. Crea il file `src/Entity/Category.php` con:
   - Proprietà id (primary key auto-increment)
   - Proprietà name (string, required)
   - Proprietà description (text, nullable)
   - Getter e setter per ogni proprietà
   - Annotazione `#[ORM\Entity]` con repositoryClass

2. Verifica che il file sia sintatticamente corretto:
   ```bash
   make enter
   php -l src/Entity/Category.php
   ```

**Test:** L'entità dovrebbe compilare senza errori.

## Esercizio 2: Creare il Repository Category

**Obiettivo:** Creare il repository per gestire le query al database.

**Passi:**
1. Crea `src/Repository/CategoryRepository.php` che:
   - Estende `ServiceEntityRepository`
   - Ha costruttore con `ManagerRegistry` e classe `Category`
   - Include metodo `findAllOrderedByName()` che ordina per nome ASC

2. Verifica la sintassi:
   ```bash
   php -l src/Repository/CategoryRepository.php
   ```

**Test:** Il repository dovrebbe istanziarsi senza errori.

## Esercizio 3: Creare il Model CategoryInput

**Obiettivo:** Creare un DTO per i dati di input.

**Passi:**
1. Crea `src/Model/CategoryInput.php` con:
   - Classe `final`
   - Proprietà `readonly` per name e description
   - Costruttore che accetta entrambi i parametri

2. Verifica:
   ```bash
   php -l src/Model/CategoryInput.php
   ```

**Test:** Dovrebbe essere possibile istanziare `new CategoryInput('nome', 'desc')`.

## Esercizio 4: Creare il Service Category

**Obiettivo:** Implementare la logica di business per Category.

**Passi:**
1. Crea `src/Service/CategoryService.php` con:
   - Costruttore che inietta `EntityManagerInterface` e `CategoryRepository`
   - Metodo `list()` che restituisce array ordinato
   - Metodo `create(CategoryInput)` che crea e salva nuova categoria
   - Metodo `update(Category, CategoryInput)` che aggiorna esistente
   - Metodo `delete(Category)` che rimuove

2. Verifica sintassi:
   ```bash
   php -l src/Service/CategoryService.php
   ```

**Test:** I metodi dovrebbero essere chiamabili (anche se il DB non esiste ancora).

## Esercizio 5: Creare il Controller API Category

**Obiettivo:** Creare gli endpoint REST per gestire Category.

**Passi:**
1. Crea `src/Controller/Api/CategoryController.php` con:
   - Route base `/api/categories`
   - Metodo `list()` GET per lista
   - Metodo `create()` POST per creazione
   - Metodo `getById(Category)` GET per singolo
   - Metodo `update(Category, Request)` PUT/PATCH per aggiornamento
   - Metodo `delete(Category)` DELETE per eliminazione
   - Metodo privato `buildInput()` per validazione
   - Metodo privato `normalize()` per output JSON

2. Verifica sintassi:
   ```bash
   php -l src/Controller/Api/CategoryController.php
   ```

**Test:** Il controller dovrebbe registrarsi senza errori di route.

## Esercizio 6: Aggiornare lo Schema Database

**Obiettivo:** Creare la tabella category nel database.

**Passi:**
1. Assicurati che i container siano attivi:
   ```bash
   make ps
   ```

2. Aggiorna lo schema:
   ```bash
   make schema
   ```

3. Verifica in phpMyAdmin (`http://localhost:8080`) che esista la tabella `category`

**Test:** La tabella dovrebbe avere colonne id, name, description.

## Esercizio 7: Testare l'API Category

**Obiettivo:** Verificare che gli endpoint funzionino correttamente.

**Passi:**
1. Crea una categoria:
   ```bash
   curl -X POST http://localhost:8000/api/categories \
     -H "Content-Type: application/json" \
     -d '{"name":"Elettronica","description":"Prodotti elettronici"}'
   ```

2. Lista le categorie:
   ```bash
   curl http://localhost:8000/api/categories
   ```

3. Ottieni la categoria creata (sostituisci 1 con l'ID effettivo):
   ```bash
   curl http://localhost:8000/api/categories/1
   ```

4. Aggiorna la categoria:
   ```bash
   curl -X PUT http://localhost:8000/api/categories/1 \
     -H "Content-Type: application/json" \
     -d '{"name":"Elettronica Pro","description":"Prodotti elettronici avanzati"}'
   ```

5. Elimina la categoria:
   ```bash
   curl -X DELETE http://localhost:8000/api/categories/1
   ```

**Test:** Ogni comando dovrebbe restituire il JSON atteso senza errori.

## Esercizio 8: Creare i Test per CategoryService

**Obiettivo:** Scrivere test unitari per il service.

**Passi:**
1. Crea `tests/Service/CategoryServiceTest.php` con:
   - Classe che estende `TestCase`
   - Metodo `testCreateReturnsCategoryEntity()` che:
     - Mock di `EntityManagerInterface` e `CategoryRepository`
     - Verifica che `persist()` e `flush()` siano chiamati
     - Crea service e chiama `create()`
     - Assert che restituisca `Category` con valori corretti

2. Esegui il test:
   ```bash
   make test
   ```

**Test:** Il test dovrebbe passare.

## Esercizio 9: Testare Validazione Input

**Obiettivo:** Verificare che la validazione degli input funzioni.

**Passi:**
1. Prova richieste con dati invalidi:
   ```bash
   # JSON malformato
   curl -X POST http://localhost:8000/api/categories \
     -H "Content-Type: application/json" \
     -d 'invalid json'

   # Nome vuoto
   curl -X POST http://localhost:8000/api/categories \
     -H "Content-Type: application/json" \
     -d '{"name":"","description":"Test"}'

   # Senza name
   curl -X POST http://localhost:8000/api/categories \
     -H "Content-Type: application/json" \
     -d '{"description":"Test"}'
   ```

2. Verifica che restituiscano errori appropriati (400 o 422)

**Test:** Le richieste invalide dovrebbero essere rifiutate con messaggi d'errore.

## Esercizio 10: Creare una Relazione (Opzionale Avanzato)

**Obiettivo:** Aggiungere una relazione tra Product e Category.

**Passi:**
1. Modifica `Product.php` per aggiungere:
   ```php
   #[ORM\ManyToOne(targetEntity: Category::class)]
   #[ORM\JoinColumn(nullable: true)]
   private ?Category $category = null;
   ```

2. Aggiungi getter/setter per category

3. Aggiorna `ProductInput` per includere categoryId

4. Modifica `ProductService` per gestire la relazione

5. Aggiorna schema: `make schema`

**Test:** Dovrebbe essere possibile assegnare categorie ai prodotti.

## Verifica Finale

Dopo aver completato tutti gli esercizi:

1. **API funziona:** Tutti gli endpoint Category rispondono correttamente
2. **Database aggiornato:** Tabella category creata con dati
3. **Test passano:** `make test` esegue senza errori
4. **Codice pulito:** Nessun errore di sintassi o logica
5. **Documentazione letta:** Hai compreso ogni passaggio

## Suggerimenti per il Debug

- **Errore 500:** Controlla log Symfony: `make logs`
- **Tabella non esiste:** Esegui `make schema`
- **Route non trovata:** Verifica che il controller sia nel namespace corretto
- **Test falliscono:** Controlla i mock e gli assert
- **JSON errori:** Valida il payload con un linter JSON

## Prossimi Passi

Una volta completati questi esercizi, puoi:
- Creare altre entità (User, Order, etc.)
- Aggiungere autenticazione JWT
- Implementare pagination e filtri
- Aggiungere validazione più complessa
- Creare frontend con JavaScript/Vue.js

Ricorda: la pratica è la chiave per imparare. Non scoraggiarti se qualcosa non funziona al primo tentativo!