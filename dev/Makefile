SHELL := /bin/bash
COMPOSE := docker compose
FILE ?= backups/db.sql

.PHONY: help setup up down stop restart logs status init seed reset destroy wp shell db export import plugins fix-perms urls

help: ## Affiche cette aide
	@echo "Commandes disponibles :"
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-10s\033[0m %s\n", $$1, $$2}'

setup: ## Crée .env, les dossiers et les permissions
	./scripts/setup.sh

.env:
	./scripts/setup.sh

up: .env ## Démarre les conteneurs
	$(COMPOSE) up -d

down: ## Arrête et supprime les conteneurs (données conservées)
	$(COMPOSE) down

stop: ## Arrête les conteneurs
	$(COMPOSE) stop

restart: ## Redémarre les conteneurs
	$(COMPOSE) restart

logs: ## Suit les logs de WordPress
	$(COMPOSE) logs -f wordpress

status: ## Affiche l'état des conteneurs
	$(COMPOSE) ps

init: up ## Installe et initialise WordPress (idempotent)
	./scripts/init.sh

seed: up ## Réimporte le contenu de démonstration (écrase les pages)
	docker compose exec -T -e A30_FORCE_SEED=1 cli wp eval-file /scripts/seed-content.php --user=admin

reset: ## Réinitialise tout (supprime la base et les fichiers WordPress)
	@echo "⚠️  Cette commande supprime la base et le volume WordPress."
	@read -p "Continuer ? [y/N] " ans; [[ $$ans == "y" || $$ans == "Y" ]] || exit 1
	$(COMPOSE) down -v
	$(MAKE) up
	$(MAKE) init

destroy: ## Supprime les conteneurs et tous les volumes
	$(COMPOSE) down -v --remove-orphans

wp: up ## Exécute WP-CLI : make wp CMD="plugin list"
	$(COMPOSE) exec -T cli wp $(CMD)

shell: ## Ouvre un shell dans le conteneur WordPress
	$(COMPOSE) exec wordpress bash

db: ## Ouvre un shell MySQL
	$(COMPOSE) exec db sh -c 'mariadb -u"$$MARIADB_USER" -p"$$MARIADB_PASSWORD" "$$MARIADB_DATABASE"'

export: ## Exporte la base dans backups/
	@mkdir -p backups
	$(COMPOSE) run --rm -T --entrypoint wp cli db export - > backups/db-$$(date +%Y%m%d-%H%M%S).sql
	@ls -lh backups | tail -n 3

import: ## Importe une base : make import FILE=backups/db.sql
	@test -f "$(FILE)" || (echo "Fichier introuvable : $(FILE)"; exit 1)
	$(COMPOSE) run --rm -T --entrypoint wp cli db import - < "$(FILE)"

plugins: up ## Installe les extensions de développement
	./scripts/plugins.sh

fix-perms: ## Corrige les permissions de wp-content (après un reset)
	docker compose run --rm --user root --entrypoint chown cli -R "$$(id -u):$$(id -g)" /var/www/html/wp-content
	mkdir -p wp-content/languages wp-content/upgrade
	chmod 777 wp-content/uploads wp-content/plugins wp-content/languages wp-content/upgrade
	chmod 755 wp-content

urls: ## Affiche les URLs utiles
	@echo "Site        : $$(grep '^WP_URL=' .env | cut -d= -f2-)"
	@echo "Admin       : $$(grep '^WP_URL=' .env | cut -d= -f2-)/wp-admin"
	@echo "Mailpit     : http://localhost:$$(grep '^MAILPIT_PORT=' .env | cut -d= -f2-)"
	@echo "phpMyAdmin  : http://localhost:$$(grep '^PMA_PORT=' .env | cut -d= -f2-)"
