# Austral Sandbox

[![Image](https://github.com/austral-project/sandbox.austral.dev/actions/workflows/image.yml/badge.svg?branch=4.x)](https://github.com/austral-project/sandbox.austral.dev/actions/workflows/image.yml)
[![Docker](https://img.shields.io/docker/v/australproject/sandbox-php?label=docker&sort=semver)](https://hub.docker.com/r/australproject/sandbox-php)
[![PHP](https://img.shields.io/badge/php-%E2%89%A5%208.4-777bb4)](https://www.php.net/releases/8.4/)
[![Symfony](https://img.shields.io/badge/symfony-7.4-black)](https://symfony.com/releases/7.4)
[![License](https://img.shields.io/github/license/austral-project/sandbox.austral.dev)](LICENSE)

Austral V4 sandbox: a Symfony application running the Austral back office with every bundle installed. It is the
application behind [sandbox.austral.dev](https://sandbox.austral.dev), and the place where the bundles are tried
together before a release.

> This project is part of [Austral](https://github.com/austral-project), a modular back office and CMS for Symfony.
> To start your own project, use the [skeleton](https://github.com/austral-project/skeleton).

## What it contains

- The `4.x` branches of the Austral bundles: admin, security, design, form, list, filter, entity, entity-file,
  entity-translate, http, domain, cache, log, email, notify, graphic-items and mcp.
- The entities of the project (`src/Entity/Austral/`), written by the [Austral recipes](https://github.com/austral-project/recipes),
  and their migrations (`migrations/`).
- The back office build (`webpack.config.mjs`, `package.json`): assets of `admin-bundle` and of the other bundles.
- `Dockerfile`: production images, built and pushed to Docker Hub by `.github/workflows/image.yml`:
  - [`australproject/sandbox-php`](https://hub.docker.com/r/australproject/sandbox-php): PHP-FPM, the code, `vendor/`
    and the built assets;
  - [`australproject/sandbox-nginx`](https://hub.docker.com/r/australproject/sandbox-nginx): the public folder only.

## Requirements

- PHP 8.4 or higher, or Docker only ([australproject/php](https://github.com/austral-project/docker-php) has Composer)
- Node.js 22.18 / 24.11 or higher, for the back office build
- MariaDB / MySQL
- A [Mercure](https://mercure.rocks) hub, for the live notifications of the back office

## Install

```bash
git clone -b 4.x https://github.com/austral-project/sandbox.austral.dev.git
cd sandbox.austral.dev
composer install
npm install && npm run build
```

Write the local settings in `.env.local` (`DATABASE_URL`, `MAILER_DSN`, `MERCURE_*`, see `.env`), then create the
database and the first administrator:

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console austral:security:user --email=you@example.com --root --create
```

The back office is on `/austral-admin`.

To work on a bundle, clone it next to this project and declare it as a Composer
[path repository](https://getcomposer.org/doc/05-repositories.md#path) in a local copy of `composer.json`, run with
`COMPOSER=<local copy> composer update 'austral/*'`: the committed `composer.json` and `composer.lock` stay those of
the published packages.

## Docker images

```bash
docker build --target php   -t australproject/sandbox-php   .
docker build --target nginx -t australproject/sandbox-nginx .
```

Both images contain no secret: the settings are given at runtime (`.env.local` mounted in the `php` container). See
[australproject/sandbox-php](https://hub.docker.com/r/australproject/sandbox-php) for the configuration, the volumes
and a Docker Compose example. Tags: `4.x-dev` for the `4.x` branch, `X.Y.Z` for the releases.

## Contributing

Contributions are welcome: see the [contributing guide](https://github.com/austral-project/.github/blob/master/CONTRIBUTING.md). To report a security issue, follow the [security policy](https://github.com/austral-project/.github/blob/master/SECURITY.md).

## License

MIT, see [LICENSE](LICENSE).

## Credits

Created by [Matthieu Beurel](https://www.mbeurel.com). Sponsored by [Yipikai Studio](https://yipikai.studio).
