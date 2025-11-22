.PHONY: help build up down restart logs shell mysql artisan migrate seed fresh install clean

# Colors for output
BLUE := \033[0;34m
GREEN := \033[0;32m
YELLOW := \033[0;33m
NC := \033[0m # No Color

help: ## Show this help message
	@echo '$(BLUE)Répar-Action Docker Commands$(NC)'
	@echo ''
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "$(GREEN)%-20s$(NC) %s\n", $$1, $$2}'

build: ## Build Docker containers
	@echo '$(BLUE)Building Docker containers...$(NC)'
	docker compose build

up: ## Start all containers
	@echo '$(BLUE)Starting containers...$(NC)'
	docker compose up -d
	@echo '$(GREEN)✓ Containers started!$(NC)'
	@echo 'Access the application at: http://localhost'

up-dev: ## Start all containers in development mode (with Vite)
	@echo '$(BLUE)Starting containers in development mode...$(NC)'
	docker compose --profile dev up -d
	@echo '$(GREEN)✓ Containers started in dev mode!$(NC)'
	@echo 'Access the application at: http://localhost'

down: ## Stop all containers
	@echo '$(BLUE)Stopping containers...$(NC)'
	docker compose down
	@echo '$(GREEN)✓ Containers stopped!$(NC)'

restart: down up ## Restart all containers

logs: ## Show logs from all containers
	docker compose logs -f

logs-app: ## Show logs from app container
	docker compose logs -f app

logs-mysql: ## Show logs from MySQL container
	docker compose logs -f mysql

logs-nginx: ## Show logs from Nginx container
	docker compose logs -f nginx

shell: ## Access app container shell
	docker compose exec app bash

mysql: ## Access MySQL CLI
	docker compose exec mysql mysql -u repar_user -p repar_action

artisan: ## Run artisan command (usage: make artisan cmd="migrate")
	docker compose exec app php artisan $(cmd)

migrate: ## Run database migrations
	@echo '$(BLUE)Running migrations...$(NC)'
	docker compose exec app php artisan migrate --force
	@echo '$(GREEN)✓ Migrations completed!$(NC)'

seed: ## Seed the database
	@echo '$(BLUE)Seeding database...$(NC)'
	docker compose exec app php artisan db:seed --force
	@echo '$(GREEN)✓ Database seeded!$(NC)'

fresh: ## Fresh migration with seed
	@echo '$(BLUE)Running fresh migration...$(NC)'
	docker compose exec app php artisan migrate:fresh --seed --force
	@echo '$(GREEN)✓ Fresh migration completed!$(NC)'

install: ## Initial installation (setup environment, build, start, migrate, seed)
	@echo '$(BLUE)Installing Répar-Action...$(NC)'
	@if [ ! -f .env ]; then \
		echo '$(YELLOW)Creating .env file...$(NC)'; \
		cp .env.docker .env; \
	fi
	@echo '$(BLUE)Building containers...$(NC)'
	docker compose build
	@echo '$(BLUE)Starting containers...$(NC)'
	docker compose up -d
	@echo '$(BLUE)Waiting for MySQL to be ready...$(NC)'
	@sleep 10
	@echo '$(BLUE)Generating application key...$(NC)'
	docker compose exec app php artisan key:generate --force
	@echo '$(BLUE)Running migrations...$(NC)'
	docker compose exec app php artisan migrate --force
	@echo '$(BLUE)Seeding database...$(NC)'
	docker compose exec app php artisan db:seed --force
	@echo '$(BLUE)Creating storage link...$(NC)'
	docker compose exec app php artisan storage:link
	@echo '$(BLUE)Clearing caches...$(NC)'
	docker compose exec app php artisan optimize:clear
	@echo '$(GREEN)✓ Installation completed!$(NC)'
	@echo ''
	@echo 'Access the application at: $(GREEN)http://localhost$(NC)'
	@echo 'Admin login: $(GREEN)admin@repar-action.com$(NC) / $(GREEN)password$(NC)'

cache-clear: ## Clear all caches
	@echo '$(BLUE)Clearing caches...$(NC)'
	docker compose exec app php artisan optimize:clear
	@echo '$(GREEN)✓ Caches cleared!$(NC)'

permissions: ## Fix storage permissions
	@echo '$(BLUE)Fixing permissions...$(NC)'
	docker compose exec app chown -R www-data:www-data /var/www/html/storage
	docker compose exec app chmod -R 755 /var/www/html/storage
	docker compose exec app chmod -R 755 /var/www/html/bootstrap/cache
	@echo '$(GREEN)✓ Permissions fixed!$(NC)'

backup: ## Backup MySQL database
	@echo '$(BLUE)Backing up database...$(NC)'
	docker compose exec mysql mysqldump -u repar_user -prepar_password repar_action > backup_$$(date +%Y%m%d_%H%M%S).sql
	@echo '$(GREEN)✓ Database backed up!$(NC)'

clean: ## Remove all containers, volumes, and images
	@echo '$(YELLOW)WARNING: This will remove all containers, volumes, and data!$(NC)'
	@echo 'Press Ctrl+C to cancel, or wait 5 seconds to continue...'
	@sleep 5
	docker compose down -v
	docker compose rm -f
	@echo '$(GREEN)✓ Cleanup completed!$(NC)'

ps: ## Show running containers
	docker compose ps

rebuild: ## Rebuild and restart containers
	@echo '$(BLUE)Rebuilding containers...$(NC)'
	docker compose down
	docker compose build --no-cache
	docker compose up -d
	@echo '$(GREEN)✓ Containers rebuilt!$(NC)'

