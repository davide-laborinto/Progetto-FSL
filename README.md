# Symfony Docker CRUD Boilerplate

Boilerplate Symfony (PHP) per backend API CRUD con struttura standard (`Controller`, `Entity`, `Model`, `Repository`, `Service`), MySQL e phpMyAdmin in ambiente Docker.

## Documentazione

📚 **[Documentazione per Tirocinanti](docs/)** - Guida completa per comprendere e estendere il progetto

## Stack e tool utilizzati

- PHP 8.3
- Symfony 7
- Doctrine ORM + Doctrine Migrations
- Twig
- PHPUnit
- Docker + Docker Compose
- MySQL 8
- phpMyAdmin
- Makefile per comandi rapidi

## Struttura progetto

```text
.
├── bin/
├── config/
│   ├── packages/
│   ├── routes/
│   ├── routes.yaml
│   └── services.yaml
├── docker-compose.yml
├── Dockerfile
├── migrations/
├── public/
├── src/
│   ├── Controller/
│   │   └── Api/
│   ├── Entity/
│   ├── Model/
│   ├── Repository/
│   └── Service/
├── templates/
├── tests/
├── Makefile
└── README.md
```

## Preparazione ambiente sviluppo

Prerequisiti:

- Docker + Docker Compose
- Make

Clona/apri il progetto e poi:

```bash
make up
```

Questo comando:

1. Builda i container
2. Avvia MySQL e phpMyAdmin
3. Avvia Symfony su `http://localhost:8000`
4. Esegue `composer install` nel container `app`

## Avvio container

- API Symfony: [http://localhost:8000](http://localhost:8000)
- phpMyAdmin: [http://localhost:8080](http://localhost:8080)
  - server: `db`
  - utente: `root`
  - password: `root`

## Creazione schema database

Dopo `make up`, crea lo schema:

```bash
make schema
```

Comando equivalente:

```bash
docker compose exec app php bin/console doctrine:schema:update --force
```

## Alias Make disponibili

- `make up` avvia stack Docker
- `make down` stop stack
- `make build` rebuild immagini
- `make restart` restart completo
- `make logs` log dei servizi
- `make ps` stato container
- `make enter` shell nel container app
- `make install` esegue `composer install`
- `make composer-install` alias di `make install`
- `make schema` crea/aggiorna schema DB
- `make test` esegue i test in `tests/`

## Esempi API CRUD Product

Base URL: `http://localhost:8000/api/products`

### POST crea Product

```bash
curl -X POST http://localhost:8000/api/products \
  -H "Content-Type: application/json" \
  -d '{"name":"Laptop","description":"Notebook 16GB RAM","price":999.99}'
```

### GET lista Product

```bash
curl http://localhost:8000/api/products
```

### GET singolo Product

```bash
curl http://localhost:8000/api/products/1
```

### PUT update Product

```bash
curl -X PUT http://localhost:8000/api/products/1 \
  -H "Content-Type: application/json" \
  -d '{"name":"Laptop Pro","description":"Notebook 32GB RAM","price":1299.99}'
```

### DELETE Product

```bash
curl -X DELETE http://localhost:8000/api/products/1
```

## Test locali

Lancia tutti i test PHPUnit dalla root:

```bash
make test
```

oppure manuale:

```bash
docker compose exec app php vendor/bin/phpunit
```
