# CarExpress — Application Laravel

Application de location de voitures CarExpress (Laravel + Docker).

## Stack technique

- Vite
- Laravel
- PHP
- Docker

## Structure du projet

```text
CarExpress — Application Laravel/
├── README.md
└── carexpress/
    ├── 000-default.conf
    ├── Dockerfile
    ├── README.md
    ├── _ide_helper.php
    ├── app/
    ├── artisan
    ├── bootstrap/
    ├── composer.json
    ├── composer.lock
    ├── config/
    ├── database/
    ├── docker-compose.yml
    ├── package-lock.json
    ├── package.json
    ├── phpunit.xml
    ├── public/
    ├── resources/
    ├── routes/
    ├── sql/
    ├── storage/
    ├── tests/
    └── vite.config.js
```

## Installation et lancement

### Avec Docker

```bash
docker compose up --build
```

### carexpress

```bash
cd carexpress
npm install
npm run dev
npm run build
```

### carexpress

```bash
cd carexpress
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Variables d'environnement

Créer un fichier `.env` (non versionné) contenant :

```env
APP_DEBUG=
APP_ENV=
APP_FAKER_LOCALE=
APP_FALLBACK_LOCALE=
APP_KEY=
APP_LOCALE=
APP_MAINTENANCE_DRIVER=
APP_NAME=
APP_TIMEZONE=
APP_URL=
AWS_ACCESS_KEY_ID=
AWS_BUCKET=
AWS_DEFAULT_REGION=
AWS_SECRET_ACCESS_KEY=
AWS_USE_PATH_STYLE_ENDPOINT=
BCRYPT_ROUNDS=
BROADCAST_CONNECTION=
CACHE_PREFIX=
CACHE_STORE=
DB_CONNECTION=
DB_DATABASE=
DB_HOST=
DB_PASSWORD=
DB_PORT=
DB_USERNAME=
FILESYSTEM_DISK=
LOG_CHANNEL=
LOG_DEPRECATIONS_CHANNEL=
LOG_LEVEL=
LOG_STACK=
MAIL_ENCRYPTION=
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME=
MAIL_HOST=
MAIL_MAILER=
MAIL_PASSWORD=
MAIL_PORT=
MAIL_USERNAME=
MEMCACHED_HOST=
QUEUE_CONNECTION=
REDIS_CLIENT=
REDIS_HOST=
REDIS_PASSWORD=
REDIS_PORT=
SESSION_DOMAIN=
SESSION_DRIVER=
SESSION_ENCRYPT=
SESSION_LIFETIME=
SESSION_PATH=
VITE_APP_NAME=
```

## Auteur

Ouattara Kiboyou Mohamed — [@kiboyou](https://github.com/kiboyou)
