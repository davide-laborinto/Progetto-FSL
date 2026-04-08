DC=docker compose

.PHONY: up down build restart logs ps enter install composer-install schema test

up:
	$(DC) up -d --build

down:
	$(DC) down

build:
	$(DC) build --no-cache

restart:
	$(DC) down && $(DC) up -d --build

logs:
	$(DC) logs -f --tail=100

ps:
	$(DC) ps

enter:
	$(DC) exec app sh

install:
	$(DC) exec app composer install

composer-install: install

schema:
	$(DC) exec app php bin/console doctrine:schema:update --force

test:
	$(DC) exec app php vendor/bin/phpunit
