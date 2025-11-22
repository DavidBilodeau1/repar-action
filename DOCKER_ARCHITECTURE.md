# Docker Architecture

## Network Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                         Host Machine                             │
│                                                                  │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │                    Docker Network                           │ │
│  │              (repar-action-network)                         │ │
│  │                                                              │ │
│  │  ┌──────────────┐      ┌──────────────┐      ┌──────────┐  │ │
│  │  │              │      │              │      │          │  │ │
│  │  │    Nginx     │─────▶│   PHP-FPM    │─────▶│  MySQL   │  │ │
│  │  │   (Alpine)   │      │   (8.4)      │      │  (8.0)   │  │ │
│  │  │              │      │              │      │          │  │ │
│  │  └──────┬───────┘      └──────────────┘      └──────────┘  │ │
│  │         │                                                   │ │
│  │         │ Port 80                                           │ │
│  │         │ (Exposed)                                         │ │
│  └─────────┼───────────────────────────────────────────────────┘ │
│            │                                                     │
│            ▼                                                     │
│     ┌─────────────┐                                             │
│     │   Browser   │                                             │
│     │ localhost   │                                             │
│     └─────────────┘                                             │
│                                                                  │
│  Development Mode Only:                                         │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │  ┌──────────────┐                                          │ │
│  │  │   Node.js    │  Port 5173 (Exposed)                     │ │
│  │  │   (Vite)     │◀─────────────────────────────────────────┼─┤
│  │  └──────────────┘                                          │ │
│  └────────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────┘
```

## Container Communication

### Internal Network (repar-action-network)

All containers communicate through the internal Docker network using service names as hostnames:

1. **Nginx → PHP-FPM**
   - Nginx forwards PHP requests to `app:9000`
   - Uses FastCGI protocol
   - No port exposed to host

2. **PHP-FPM → MySQL**
   - Application connects to `mysql:3306`
   - Uses internal network only
   - **MySQL port NOT exposed to host** (secure)

3. **Nginx → Node.js** (Dev mode only)
   - Proxies Vite HMR requests to `node:5173`
   - Enables hot module replacement

### Exposed Ports

Only these ports are accessible from the host machine:

- **Port 80** (configurable via `APP_PORT`) - Nginx web server
- **Port 5173** (dev mode only, configurable via `VITE_PORT`) - Vite dev server

### Security Benefits

✅ **MySQL is NOT exposed to host**
- Reduces attack surface
- Prevents unauthorized external access
- Only accessible from within Docker network
- Can only be accessed via `docker compose exec`

✅ **Minimal port exposure**
- Only web server port is exposed
- All inter-container communication is internal
- Follows principle of least privilege

## Service Details

### MySQL Container
- **Image:** mysql:8.0
- **Container Name:** repar-action-mysql
- **Network:** repar-action-network (internal only)
- **Port:** 3306 (exposed to network, NOT to host)
- **Volume:** mysql_data (persistent storage)
- **Health Check:** Automatic health monitoring

### PHP-FPM Container
- **Image:** Custom (built from Dockerfile)
- **Base:** php:8.4-fpm
- **Container Name:** repar-action-app
- **Network:** repar-action-network
- **Port:** 9000 (internal only)
- **Volumes:** Application code, storage, cache

### Nginx Container
- **Image:** nginx:alpine
- **Container Name:** repar-action-nginx
- **Network:** repar-action-network
- **Port:** 80 (exposed to host)
- **Volumes:** Application code, nginx config

### Node.js Container (Dev Mode)
- **Image:** node:20-alpine
- **Container Name:** repar-action-node
- **Network:** repar-action-network
- **Port:** 5173 (exposed to host)
- **Profile:** dev (only runs with `--profile dev`)

## Data Persistence

### Volumes

1. **mysql_data**
   - Stores MySQL database files
   - Persists across container restarts
   - Located in Docker's volume directory

2. **Application Code** (bind mount)
   - Mounted from host to containers
   - Allows live code editing
   - Shared across all containers

3. **Storage** (bind mount)
   - Laravel storage directory
   - Persists uploaded files and logs

## Environment Variables

### Database Connection (Internal)
```env
DB_CONNECTION=mysql
DB_HOST=mysql          # Docker service name (internal)
DB_PORT=3306           # Internal port
DB_DATABASE=repar_action
DB_USERNAME=repar_user
DB_PASSWORD=repar_password
```

### Application
```env
APP_PORT=80            # External port for Nginx
VITE_PORT=5173         # External port for Vite (dev)
```

## Accessing Services

### From Host Machine

**Web Application:**
```bash
http://localhost:80
```

**MySQL Database:**
```bash
# Must use docker exec (port not exposed)
docker compose exec mysql mysql -u repar_user -p repar_action
```

**Application Container:**
```bash
docker compose exec app bash
```

### From Within Containers

**From PHP to MySQL:**
```php
// Uses DB_HOST=mysql (service name)
DB::connection(); // Connects to mysql:3306
```

**From Nginx to PHP-FPM:**
```nginx
# nginx.conf
fastcgi_pass app:9000;  # Service name:port
```

## Development vs Production

### Development Mode
```bash
docker compose --profile dev up -d
```
- Includes Node.js container for Vite
- Hot module replacement enabled
- Debug mode enabled
- Vite port 5173 exposed

### Production Mode
```bash
docker compose up -d
```
- No Node.js container
- Assets pre-built
- Debug mode disabled
- Only port 80 exposed

## Security Best Practices

✅ **Implemented:**
- MySQL not exposed to host
- Minimal port exposure
- Internal network for container communication
- Health checks for database
- Restart policies for reliability

🔒 **Recommended for Production:**
- Use strong passwords (change defaults)
- Enable SSL/TLS for Nginx
- Set `APP_DEBUG=false`
- Use secrets management
- Regular security updates
- Implement rate limiting
- Add firewall rules

## Troubleshooting Network Issues

### Check Network
```bash
docker network ls
docker network inspect repar-action-network
```

### Check Container Connectivity
```bash
# From app container to MySQL
docker compose exec app ping mysql

# Check if MySQL is listening
docker compose exec mysql netstat -tlnp | grep 3306
```

### View Container IPs
```bash
docker compose ps
docker inspect repar-action-mysql | grep IPAddress
```

