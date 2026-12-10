# australproject/sandbox-nginx

Nginx image of the **[Austral](https://github.com/austral-project) V4 sandbox** ([sandbox.austral.dev](https://sandbox.austral.dev)). It holds the `public/` folder of the application only (front controller, built assets, bundle assets) and sends the PHP requests to the PHP-FPM container.

- Source: [austral-project/sandbox.austral.dev](https://github.com/austral-project/sandbox.austral.dev) (`Dockerfile`, target `nginx`)
- Base image: [australproject/nginx:1.28](https://hub.docker.com/r/australproject/nginx)
- Paired with: [australproject/sandbox-php](https://hub.docker.com/r/australproject/sandbox-php), same tag

No code, no `vendor/`, no `.env` file and no secret in this image.

## Tags

| Tag | Built from |
|-----|------------|
| `4.x-dev` | Every push on the `4.x` branch |
| `4.0.0`, `4.0`, `latest` | Release tags (`v4.0.0`) |
| `4.0.0-beta.1`… | Pre-release tags, no `latest` |

Always use the same tag for `sandbox-nginx` and `sandbox-php`: the public folder of one build only works with the code of the same build.

## Configuration

The settings are those of [australproject/nginx](https://github.com/austral-project/docker-nginx). The main ones:

| Variable | Default | Purpose |
|----------|---------|---------|
| `FASTCGI_PASS` | `php:9900` | PHP-FPM service, `host` or `host:port` |
| `PUBLIC_DIR` | `public` | Public folder, relative to `/home/www-data/website` |
| `HTTPS` | `on` | Behind a TLS proxy (Traefik…) |

Mount the same `public/uploads` and `public/thumbnail` volumes as the PHP container. The private files (`storage/`) are never mounted here: they are served by PHP.

See [australproject/sandbox-php](https://hub.docker.com/r/australproject/sandbox-php) for a complete Docker Compose example.

## License

MIT. Austral is sponsored by [Yipikai Studio](https://yipikai.studio).
