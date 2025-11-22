# Répar-Action

A web application for managing a non-profit organization of répar-acteurs (repairmen) who meet periodically to repair items for clients.

## Features

### 🌐 Public Pages (No Login Required)
- View upcoming repair events
- Submit broken items for repair
- Multi-language support (English/French)

### 👨‍💼 Admin Dashboard
- Approve/reject répar-acteur registrations
- Approve/reject submitted items
- Create and manage repair events
- Assign items to répar-acteurs
- Comprehensive analytics dashboard with:
  - Overall statistics
  - Repair success rate
  - Items by status and category
  - Monthly trends
  - Top répar-acteurs
  - Events statistics
  - Recent activity

### 🔧 Répar-acteur Dashboard
- View assigned items
- Update item status (In Progress, Repaired, Unrepairable)
- Add repair notes
- Track repair progress

## Tech Stack

- **Backend:** Laravel 12 (PHP 8.4)
- **Frontend:** Livewire 3, Blade Templates, Tailwind CSS
- **Authentication:** Laravel Jetstream
- **Database:** MySQL 8.0
- **Containerization:** Docker & Docker Compose

## Quick Start with Docker (Recommended)

### Prerequisites
- Docker (20.10+)
- Docker Compose (2.0+)

### Installation

#### Option 1: Using the install script (Easiest)

```bash
./docker-install.sh
```

#### Option 2: Using Makefile

```bash
make install
```

#### Option 3: Manual installation

```bash
# Copy environment file
cp .env.docker .env

# Build and start containers
docker compose up -d

# Wait for MySQL to be ready (about 15 seconds)
sleep 15

# Generate application key
docker compose exec app php artisan key:generate --force

# Run migrations
docker compose exec app php artisan migrate --force

# Seed database
docker compose exec app php artisan db:seed --force

# Create storage link
docker compose exec app php artisan storage:link
```

### Access the Application

- **URL:** http://localhost
- **Admin Login:**
  - Email: `admin@repar-action.com`
  - Password: `password`
- **Répar-acteur Login:**
  - Email: `jean@repar-action.com`
  - Password: `password`

## Docker Commands

### Using Makefile (Recommended)

```bash
make help              # Show all available commands
make up                # Start containers
make up-dev            # Start with Vite dev server
make down              # Stop containers
make restart           # Restart containers
make logs              # View logs
make shell             # Access app container
make mysql             # Access MySQL CLI
make migrate           # Run migrations
make seed              # Seed database
make fresh             # Fresh migration with seed
make cache-clear       # Clear all caches
make permissions       # Fix storage permissions
make backup            # Backup database
```

### Using Docker Compose Directly

```bash
# Start containers
docker compose up -d

# Stop containers
docker compose down

# View logs
docker compose logs -f

# Run artisan commands
docker compose exec app php artisan <command>

# Access MySQL (not exposed to host, use docker exec)
docker compose exec mysql mysql -u repar_user -p repar_action
```

**Note:** MySQL runs on an internal Docker network and is not exposed to the host for security.

## Development Mode

### Option 1: Run Vite separately (Recommended for development)

```bash
# Start Docker containers
docker compose up -d

# In a separate terminal, run Vite dev server
npm run dev
```

### Option 2: Run Vite in Docker

```bash
docker compose --profile dev up -d
```

**Note:** The production nginx config doesn't proxy to Vite. For full HMR support in Docker, you may need to access Vite directly on port 5173 or use Option 1.

## Manual Installation (Without Docker)

### Prerequisites
- PHP 8.4+
- Composer
- Node.js 20+
- MySQL 8.0+

### Steps

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=repar_action
# DB_USERNAME=your_username
# DB_PASSWORD=your_password

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Create storage link
php artisan storage:link

# Build assets
npm run build

# Start development server
php artisan serve
```

## Configuration

### Environment Variables

Key environment variables in `.env`:

```env
APP_NAME="Répar-Action"
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=repar_action
DB_USERNAME=repar_user
DB_PASSWORD=repar_password

APP_PORT=80          # Web server port
VITE_PORT=5173       # Vite dev server port
```

## Database Schema

- **users** - Admin and répar-acteur accounts
- **categories** - Item categories (bilingual)
- **repar_actions** - Repair events
- **items** - Broken items submitted for repair

## User Roles

1. **Admin** - Full access to manage users, items, and events
2. **Répar-acteur** - Can view and update assigned items (requires approval)
3. **Public/Guest** - Can view events and submit items

## Multi-Language Support

The application supports English and French. Users can switch languages using the language selector in the navigation.

## Troubleshooting

See [DOCKER_SETUP.md](DOCKER_SETUP.md) for detailed troubleshooting guide.

### Common Issues

**Permission errors:**
```bash
make permissions
```

**Database connection issues:**
```bash
docker compose logs mysql
docker compose restart mysql
```

**Clear all caches:**
```bash
make cache-clear
```

## License

This project is open-sourced software licensed under the MIT license.
