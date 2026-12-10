# australproject/sandbox-php

PHP-FPM image of the **[Austral](https://github.com/austral-project) V4 sandbox**: a Symfony 7.4 application running the Austral back office with every bundle installed. It is the application behind [sandbox.austral.dev](https://sandbox.austral.dev).

- Source: [austral-project/sandbox.austral.dev](https://github.com/austral-project/sandbox.austral.dev) (`Dockerfile`, target `php`)
- Base image: [australproject/php:8.4](https://hub.docker.com/r/australproject/php)
- Paired with: [australproject/sandbox-nginx](https://hub.docker.com/r/australproject/sandbox-nginx), same tag

The image contains the code, `vendor/` (no dev packages) and the built assets of the back office. It contains **no secret and no configuration of an environment**: everything is given at runtime.

## Tags

| Tag | Built from |
|-----|------------|
| `4.x-dev` | Every push on the `4.x` branch |
| `4.0.0`, `4.0`, `latest` | Release tags (`v4.0.0`) |
| `4.0.0-beta.1`… | Pre-release tags, no `latest` |

Always use the same tag for `sandbox-php` and `sandbox-nginx`: both are built from the same commit.

## Configuration

Mount a `.env.local` file on `/home/www-data/website/.env.local` (or set the same environment variables):

```dotenv
APP_ENV=prod
APP_DEBUG=0
APP_SECRET=…                          # openssl rand -hex 16
DEFAULT_URI=https://sandbox.example.com
DATABASE_URL="mysql://user:password@mysql:3306/austral_sandbox?serverVersion=mariadb-10.7.1"
MAILER_DSN=smtp://smtp:25
MERCURE_URL=https://mercure.example.com/.well-known/mercure
MERCURE_PUBLIC_URL=https://mercure.example.com/.well-known/mercure
MERCURE_JWT_SECRET=…
MERCURE_JWT_ISSUER=https://sandbox.example.com
AUSTRAL_NOTIFY_DEPLOYMENT_KEY=…        # 32 characters at least, empty: no deployment route
```

## Volumes

| Path in the container | Content |
|-----------------------|---------|
| `/home/www-data/website/public/uploads` | Public files uploaded in the back office (also mounted in nginx) |
| `/home/www-data/website/public/thumbnail` | Thumbnails of the public files, can be rebuilt (also mounted in nginx) |
| `/home/www-data/website/storage` | Private files and their thumbnails, served by PHP only |
| `/home/www-data/website/var/log` | Logs |

## Example

```yaml
services:
  php:
    image: australproject/sandbox-php:4.x-dev
    volumes:
      - ./env.local:/home/www-data/website/.env.local:ro
      - uploads:/home/www-data/website/public/uploads
      - thumbnail:/home/www-data/website/public/thumbnail
      - storage:/home/www-data/website/storage
  nginx:
    image: australproject/sandbox-nginx:4.x-dev
    ports: ["8080:80"]
    volumes:
      - uploads:/home/www-data/website/public/uploads
      - thumbnail:/home/www-data/website/public/thumbnail

volumes:
  uploads:
  thumbnail:
  storage:
```

Then create the database schema and the first administrator:

```bash
docker compose exec -u www-data php php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec -u www-data php php bin/console austral:security:user --email=you@example.com --root --create
```

The back office is on `/austral-admin`.

## License

MIT. Austral is sponsored by [Yipikai Studio](https://yipikai.studio).
