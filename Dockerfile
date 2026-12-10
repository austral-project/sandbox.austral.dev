# Production images of sandbox.austral.dev, on the Austral images (https://github.com/austral-project/docker-php,
# https://github.com/austral-project/docker-nginx), same model as austral/skeleton:
#
#   docker build --target php   -t australproject/sandbox-php   .
#   docker build --target nginx -t australproject/sandbox-nginx .
#
# Built and pushed by .github/workflows/image.yml. No secret in the images: they are given at runtime.

ARG PHP_IMAGE=australproject/php:8.4
ARG NGINX_IMAGE=australproject/nginx:1.28
ARG NODE_IMAGE=node:24-alpine

# ---------- PHP dependencies (no dev) ----------
FROM ${PHP_IMAGE} AS vendor
ENV APP_ENV=prod APP_DEBUG=0 COMPOSER_ALLOW_SUPERUSER=1
WORKDIR /home/www-data/website
# Dependencies first, for the Docker cache: they change less often than the code
COPY composer.json composer.lock symfony.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --no-progress --prefer-dist
COPY . .
RUN composer dump-autoload --no-dev --classmap-authoritative \
  && php bin/console assets:install public --no-debug

# ---------- Styles and scripts of the back office ----------
FROM ${NODE_IMAGE} AS assets
WORKDIR /home/www-data/website
COPY package.json package-lock.json ./
# @austral/admin is installed from vendor/austral/admin-bundle ("file:" dependency), and admin-bundle reads the
# encore.mjs of the other Austral bundles
COPY --from=vendor /home/www-data/website/vendor/austral ./vendor/austral
RUN npm ci
COPY . .
RUN npm run build

# ---------- PHP-FPM ----------
FROM ${PHP_IMAGE} AS php
ENV APP_ENV=prod APP_DEBUG=0
WORKDIR /home/www-data/website
COPY --from=vendor --chown=www-data:www-data /home/www-data/website ./
COPY --from=assets --chown=www-data:www-data /home/www-data/website/public/build ./public/build
# Folders written at runtime (uploads and thumbnails are volumes)
RUN mkdir -p var public/uploads public/thumbnail \
  && chown -R www-data:www-data var public/uploads public/thumbnail
# Build metadata (not secret), given by the Image workflow; defaults for a plain local "docker build". At the end of
# the stage: a new value only rebuilds this layer.
ARG BUILD_DATE="unknown"
ARG BUILD_VERSION="local"
ARG BUILD_BRANCH="local"
ARG BUILD_COMMIT="local"
ENV BUILD_DATE=${BUILD_DATE} \
    BUILD_VERSION=${BUILD_VERSION} \
    BUILD_BRANCH=${BUILD_BRANCH} \
    BUILD_COMMIT=${BUILD_COMMIT}
CMD ["php-fpm"]

# ---------- Nginx: the public folder only ----------
FROM ${NGINX_IMAGE} AS nginx
WORKDIR /home/www-data/website
COPY --from=php /home/www-data/website/public ./public
# Build metadata (not secret), given by the Image workflow; defaults for a plain local "docker build". At the end of
# the stage: a new value only rebuilds this layer.
ARG BUILD_DATE="unknown"
ARG BUILD_VERSION="local"
ARG BUILD_BRANCH="local"
ARG BUILD_COMMIT="local"
ENV BUILD_DATE=${BUILD_DATE} \
    BUILD_VERSION=${BUILD_VERSION} \
    BUILD_BRANCH=${BUILD_BRANCH} \
    BUILD_COMMIT=${BUILD_COMMIT}
