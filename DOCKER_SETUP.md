# Docker Setup for Répar-Action

This guide will help you set up and run the Répar-Action application using Docker and Docker Compose with MySQL database.

## Prerequisites

- Docker (version 20.10 or higher)
- Docker Compose (version 2.0 or higher)

## Quick Start

### 1. Clone the Repository

```bash
git clone <your-repository-url>
cd repar-action
```

### 2. Set Up Environment File

Copy the Docker environment file:

```bash
cp .env.docker .env
```

**Important:** Generate a new application key:

```bash
docker compose run --rm app php artisan key:generate
```

### 3. Build and Start Containers

```bash
docker compose up -d
```

This will start:
- **MySQL** database (internal network only, not exposed to host)
- **Nginx** web server on port 80
- **PHP-FPM** application container

### 4. Install Dependencies and Set Up Database

```bash
# Run migrations
docker compose exec app php artisan migrate --force

# Seed the database with initial data
docker compose exec app php artisan db:seed --force

# Create storage link
docker compose exec app php artisan storage:link
```

### 5. Access the Application

Open your browser and navigate to:
- **Application:** http://localhost
- **Admin Login:** http://localhost/login
  - Email: `admin@repar-action.com`
  - Password: `password`

## Development Mode

To run the application in development mode with Vite hot module replacement:

### Option 1: Using the dev profile (Recommended)

```bash
docker compose --profile dev up -d
```

This will additionally start:
- **Node.js** container with Vite dev server on port 5173

**Note:** For Vite HMR to work with nginx, you need to use the development nginx config:

```bash
# Stop nginx first
docker compose stop nginx

# Update nginx to use dev config
docker compose exec nginx sh -c "cp /var/www/html/docker/nginx/nginx-dev.conf /etc/nginx/conf.d/default.conf && nginx -s reload"

# Or manually update docker-compose.yml to mount nginx-dev.conf instead of nginx.conf
```

### Option 2: Run Vite separately (Simpler)

```bash
# Start normal containers
docker compose up -d

# In a separate terminal, run Vite dev server
npm run dev
```

Access the application at: http://localhost

## Common Commands

### View Logs

```bash
# All containers
docker compose logs -f

# Specific container
docker compose logs -f app
docker compose logs -f mysql
docker compose logs -f nginx
```

### Execute Artisan Commands

```bash
docker compose exec app php artisan <command>

# Examples:
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
docker compose exec app php artisan cache:clear
docker compose exec app php artisan config:clear
```

### Access MySQL Database

```bash
# Using docker exec (recommended - MySQL is not exposed to host)
docker compose exec mysql mysql -u repar_user -p repar_action
```

Default password: `repar_password` (change this in `.env`)

**Note:** MySQL runs on the internal Docker network and is not exposed to the host machine for security. To access it, you must use `docker compose exec` as shown above.

### Connect MySQL from External Tools (Optional)

If you need to connect to MySQL from external tools like MySQL Workbench, TablePlus, or DBeaver, you can temporarily expose the port by adding this to your `docker-compose.yml` under the `mysql` service:

```yaml
ports:
  - "3306:3306"
```

Then restart the containers:
```bash
docker compose down
docker compose up -d
```

You can then connect using:
- Host: `127.0.0.1` or `localhost`
- Port: `3306`
- Database: `repar_action`
- Username: `repar_user`
- Password: `repar_password`

**Security Note:** Remove the port mapping when not needed, especially in production environments.

### Rebuild Containers

```bash
# Rebuild all containers
docker compose build

# Rebuild specific container
docker compose build app

# Rebuild and restart
docker compose up -d --build
```

### Stop Containers

```bash
# Stop all containers
docker compose down

# Stop and remove volumes (WARNING: This will delete your database!)
docker compose down -v
```

### Access Container Shell

```bash
# PHP application container
docker compose exec app bash

# MySQL container
docker compose exec mysql bash

# Nginx container
docker compose exec nginx sh
```

## Configuration

### Environment Variables

Edit the `.env` file to customize:

- **Database Settings:**
  - `DB_DATABASE` - Database name (default: repar_action)
  - `DB_USERNAME` - Database user (default: repar_user)
  - `DB_PASSWORD` - Database password (default: repar_password)
  - Note: `DB_HOST` should remain as `mysql` (Docker service name)
  - Note: MySQL port 3306 is not exposed to host for security

- **Application Settings:**
  - `APP_PORT` - Web server port (default: 80)
  - `APP_ENV` - Environment (production/local)
  - `APP_DEBUG` - Debug mode (true/false)

### Port Conflicts

If port 80 is already in use, change it in `.env`:

```env
APP_PORT=8080
```

Then restart:

```bash
docker compose down
docker compose up -d
```

Access at: http://localhost:8080

## Troubleshooting

### Permission Issues

If you encounter permission errors:

```bash
docker compose exec app chown -R www-data:www-data /var/www/html/storage
docker compose exec app chmod -R 755 /var/www/html/storage
docker compose exec app chmod -R 755 /var/www/html/bootstrap/cache
```

### Database Connection Issues

1. Check if MySQL is healthy:
```bash
docker compose ps
```

2. Wait for MySQL to be ready:
```bash
docker compose logs mysql
```

3. Test connection:
```bash
docker compose exec app php artisan migrate:status
```

### Clear All Caches

```bash
docker compose exec app php artisan optimize:clear
```

## Production Deployment

For production deployment:

1. Update `.env`:
```env
APP_ENV=production
APP_DEBUG=false
```

2. Set strong passwords for database

3. Configure proper domain in `APP_URL`

4. Use HTTPS with SSL certificates

5. Set up proper backup strategy for MySQL data

## Backup and Restore

### Backup Database

```bash
docker compose exec mysql mysqldump -u repar_user -p repar_action > backup.sql
```

### Restore Database

```bash
docker compose exec -T mysql mysql -u repar_user -p repar_action < backup.sql
```

## Support

For issues or questions, please refer to the main README.md or create an issue in the repository.

