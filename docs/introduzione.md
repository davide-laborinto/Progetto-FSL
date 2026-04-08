# Introduzione al Progetto

## Cos'è questo progetto?

Questo è un **boilerplate** (modello di partenza) per creare API RESTful in PHP utilizzando il framework **Symfony**. L'applicazione fornisce operazioni CRUD (Create, Read, Update, Delete) per gestire entità nel database.

## Entità di esempio: Product

Il progetto include già un'entità di esempio chiamata **Product** (Prodotto), che rappresenta un prodotto con:
- Nome
- Descrizione (opzionale)
- Prezzo

## Stack Tecnologico

### Backend
- **PHP 8.3+**: Linguaggio di programmazione
- **Symfony 7**: Framework PHP per applicazioni web
- **Doctrine ORM**: Libreria per mappare oggetti PHP al database
- **MySQL 8**: Database relazionale

### Ambiente di Sviluppo
- **Docker & Docker Compose**: Containerizzazione per ambiente isolato
- **phpMyAdmin**: Interfaccia web per gestire il database
- **PHPUnit**: Framework per testing automatico

### Frontend (base)
- **Twig**: Template engine per rendering HTML
- **Symfony Forms** (non utilizzato in questo progetto, ma disponibile)

## Come funziona l'API

L'applicazione espone endpoint REST per gestire i prodotti:

- `GET /api/products` - Lista tutti i prodotti
- `POST /api/products` - Crea un nuovo prodotto
- `GET /api/products/{id}` - Ottieni un prodotto specifico
- `PUT /api/products/{id}` - Aggiorna un prodotto
- `PATCH /api/products/{id}` - Aggiorna parzialmente un prodotto
- `DELETE /api/products/{id}` - Elimina un prodotto

## Ambiente di Sviluppo

L'applicazione gira in container Docker:
- **App Symfony**: `http://localhost:8000`
- **phpMyAdmin**: `http://localhost:8080` (server: db, user: root, password: root)

## Comandi utili

```bash
# Avvia l'ambiente
make up

# Crea/aggiorna lo schema del database (con schema si intende la struttura delle tabelle vuote)
make schema

# Esegui i test che hai configurato
make test

# Entra nel container dell'app
make enter
```

## Prossimi passi

Dopo aver compreso questa introduzione, leggi la documentazione sull'[architettura](architettura.md) per capire come è strutturato il codice.