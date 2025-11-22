#!/bin/bash

# Colors
BLUE='\033[0;34m'
GREEN='\033[0;32m'
YELLOW='\033[0;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

echo -e "${BLUE}╔════════════════════════════════════════╗${NC}"
echo -e "${BLUE}║   Répar-Action Docker Installation    ║${NC}"
echo -e "${BLUE}╔════════════════════════════════════════╗${NC}"
echo ""

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    echo -e "${RED}✗ Docker is not installed!${NC}"
    echo "Please install Docker from: https://docs.docker.com/get-docker/"
    exit 1
fi

# Check if Docker Compose is installed
if ! command -v docker compose &> /dev/null; then
    echo -e "${RED}✗ Docker Compose is not installed!${NC}"
    echo "Please install Docker Compose from: https://docs.docker.com/compose/install/"
    exit 1
fi

echo -e "${GREEN}✓ Docker is installed${NC}"
echo -e "${GREEN}✓ Docker Compose is installed${NC}"
echo ""

# Create .env file if it doesn't exist
if [ ! -f .env ]; then
    echo -e "${YELLOW}Creating .env file...${NC}"
    cp .env.docker .env
    echo -e "${GREEN}✓ .env file created${NC}"
else
    echo -e "${YELLOW}⚠ .env file already exists, skipping...${NC}"
fi

echo ""
echo -e "${BLUE}Building Docker containers...${NC}"
docker compose build

if [ $? -ne 0 ]; then
    echo -e "${RED}✗ Failed to build containers${NC}"
    exit 1
fi

echo ""
echo -e "${BLUE}Starting containers...${NC}"
docker compose up -d

if [ $? -ne 0 ]; then
    echo -e "${RED}✗ Failed to start containers${NC}"
    exit 1
fi

echo ""
echo -e "${BLUE}Waiting for MySQL to be ready...${NC}"
sleep 15

echo ""
echo -e "${BLUE}Generating application key...${NC}"
docker compose exec app php artisan key:generate --force

echo ""
echo -e "${BLUE}Running database migrations...${NC}"
docker compose exec app php artisan migrate --force

if [ $? -ne 0 ]; then
    echo -e "${RED}✗ Failed to run migrations${NC}"
    echo "Trying again in 5 seconds..."
    sleep 5
    docker compose exec app php artisan migrate --force
fi

echo ""
echo -e "${BLUE}Seeding database...${NC}"
docker compose exec app php artisan db:seed --force

echo ""
echo -e "${BLUE}Creating storage link...${NC}"
docker compose exec app php artisan storage:link

echo ""
echo -e "${BLUE}Clearing caches...${NC}"
docker compose exec app php artisan optimize:clear

echo ""
echo -e "${GREEN}╔════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║     Installation Completed! 🎉         ║${NC}"
echo -e "${GREEN}╔════════════════════════════════════════╗${NC}"
echo ""
echo -e "Application URL: ${GREEN}http://localhost${NC}"
echo ""
echo -e "Admin Login:"
echo -e "  Email:    ${GREEN}admin@repar-action.com${NC}"
echo -e "  Password: ${GREEN}password${NC}"
echo ""
echo -e "Répar-acteur Login:"
echo -e "  Email:    ${GREEN}jean@repar-action.com${NC}"
echo -e "  Password: ${GREEN}password${NC}"
echo ""
echo -e "${YELLOW}Useful Commands:${NC}"
echo -e "  View logs:        ${BLUE}docker compose logs -f${NC}"
echo -e "  Stop containers:  ${BLUE}docker compose down${NC}"
echo -e "  Restart:          ${BLUE}docker compose restart${NC}"
echo -e "  Run artisan:      ${BLUE}docker compose exec app php artisan <command>${NC}"
echo ""

