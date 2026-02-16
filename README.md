# Laravel 12 Docker Stack

This project comes with a production-ready Docker image based on Alpine Linux using PHP 8.4.

## Docker Usage

### Example: `docker-compose.yml`

Here is a comprehensive example of how to use the image with MySQL, Redis, Queue Worker, and Scheduler.

```yaml
services:
  # 1. Main Web Service (Nginx + PHP-FPM)
  web:
    image: napadon/laravel-stack:12-php8.4-alpine-v1
    restart: unless-stopped
    ports:
      - "8080:80"
    volumes:
      - .:/var/www/html
    environment:
      DB_HOST: db
      REDIS_HOST: redis
    depends_on:
      - db
      - redis
    networks:
      - laravel

  # 2. Queue Worker (Runs php artisan queue:work)
  worker:
    image: napadon/laravel-stack:12-php8.4-alpine-v1
    restart: unless-stopped
    command: php artisan queue:work --tries=3
    volumes:
      - .:/var/www/html
    depends_on:
      - db
      - redis
    networks:
      - laravel

  # 3. Scheduler (Runs php artisan schedule:run every minute)
  scheduler:
    image: napadon/laravel-stack:12-php8.4-alpine-v1
    restart: unless-stopped
    command: /bin/sh -c "while [ true ]; do php artisan schedule:run --verbose --no-interaction & sleep 60; done"
    volumes:
      - .:/var/www/html
    depends_on:
      - db
      - redis
    networks:
      - laravel

  # 4. Database (MySQL/MariaDB)
  db:
    image: mariadb:10.6
    restart: unless-stopped
    environment:
      MYSQL_ROOT_PASSWORD: root
      MYSQL_DATABASE: laravel
      MYSQL_USER: laravel
      MYSQL_PASSWORD: password
    volumes:
      - db_data:/var/lib/mysql
    networks:
      - laravel

  # 5. Redis (Cache/Queue)
  redis:
    image: redis:alpine
    restart: unless-stopped
    networks:
      - laravel

networks:
  laravel:
    driver: bridge

volumes:
  db_data:
```

### Included Features
- **PHP 8.4** (FPM) on **Alpine Linux**
- **Nginx** & **Supervisor** integrated
- **Extensions**: `bcmath`, `intl`, `gd`, `zip`, `pdo_mysql`, `pdo_pgsql`, `sqlite`, `redis`, `soap`, `sockets`
- **Database Drivers**: MySQL, MariaDB, PostgreSQL, SQL Server (`sqlsrv`, `pdo_sqlsrv`)
- **Tools**: `nodejs`, `npm`, `bash`, `nano`, `git`, `composer`, `mariadb-client`, `postgresql-client`
