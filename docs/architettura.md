# Architettura e Struttura del Progetto

## Struttura delle Cartelle

```
src/
├── Controller/          # Controller per gestire le richieste HTTP
│   ├── Api/            # Controller per API REST
│   └── HomeController.php  # Controller per pagina home
├── Entity/             # Classi che rappresentano tabelle del database
├── Model/              # Classi per input/output (DTO)
├── Repository/         # Classi per query al database
└── Service/            # Logica di business

config/                 # Configurazioni Symfony
├── packages/          # Configurazione pacchetti (Doctrine, Framework, etc.)
├── routes.yaml        # Definizione rotte
└── services.yaml      # Definizione servizi

templates/             # Template Twig per rendering HTML
tests/                 # Test automatici PHPUnit
migrations/            # Migrazioni database Doctrine
public/                # File pubblici (index.php, assets)
```

## Pattern Architetturali Utilizzati

### 1. MVC (Model-View-Controller)
- **Model**: Entity, Repository, Service
- **View**: Template Twig (ma in realtà il view non lo abbiamo in questo progetto, solitamente è la parte grafica/frontend)
- **Controller**: Gestisce richieste HTTP e coordina Model/View

### 2. Repository Pattern
- Le query al database sono centralizzate nei Repository
- I Controller non accedono direttamente a Doctrine

### 3. Service Layer
- La logica di business è nei Service
- I Controller chiamano i Service, non Doctrine direttamente

### 4. Dependency Injection
- Symfony inietta automaticamente le dipendenze (EntityManager, Repository, etc.)

## Flusso di una Richiesta API

Prendiamo come esempio `GET /api/products`:

1. **Richiesta arriva** al `ProductController::list()`
2. **Controller chiama** `ProductService::list()`
3. **Service chiama** `ProductRepository::findAllOrderedByName()`
4. **Repository esegue query** Doctrine e restituisce array di Product
5. **Service restituisce** array a Controller
6. **Controller normalizza** i dati in array associativo
7. **Controller restituisce** JSON response

## Componenti Chiave

### Entity
- Classi PHP che rappresentano tabelle del database
- Annotazioni Doctrine per mapping colonne
- Getter/Setter per accesso ai dati

### Repository
- Estendono `ServiceEntityRepository`
- Contengono metodi per query custom al database
- Esempio: `findAllOrderedByName()`

### Service
- Contengono logica di business (che significa "quello che la tua app può fare" in sostanza)
- Coordinano EntityManager e Repository
- Metodi CRUD: create, read, update, delete

### Controller
- Ricevono richieste HTTP
- Chiamano Service per logica
- Restituiscono risposte (JSON per API, HTML per web)

### Model (DTO)
- Classi per trasferire dati tra layer
- DTO servono per trasformare un oggetto PHP in un oggetto del database
- Esempio: `ProductInput` per dati di creazione/aggiornamento

## Database

- **MySQL 8** in container Docker
- **Doctrine ORM** per mapping oggetto-relazionale
- **Migrazioni** per versionamento schema database
- **phpMyAdmin** per gestione visuale del DB

## Testing

- **PHPUnit** per test unitari
- Test nei namespace `App\Tests`
- Esempio: `ProductServiceTest` testa il Service

## Configurazione

- **routes.yaml**: Rotte definite con attributi nei Controller
- **services.yaml**: Autowiring abilitato per dependency injection
- **doctrine.yaml**: Configurazione database e ORM

Questa architettura permette di:
- Separare chiaramente le responsabilità
- Facilitare i test (mock dei Service)
- Mantenere il codice organizzato e scalabile
- Seguire le best practice di Symfony