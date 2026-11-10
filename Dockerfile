# syntax=docker/dockerfile:1

# Production image (PLT-CI-02): Nginx + PHP-FPM from serversideup/php.
# The same image runs the web app, the queue worker and the migrations;
# compose.deploy.yaml shows how (used by Coolify).

# Build: Composer dependencies and front-end assets. Wayfinder runs artisan
# during the Vite build, so this stage needs PHP and Node together.
FROM serversideup/php:8.5-cli AS build

USER root
COPY --from=node:22-trixie-slim /usr/local/bin/node /usr/local/bin/node
COPY --from=node:22-trixie-slim /usr/local/lib/node_modules /usr/local/lib/node_modules
RUN ln -s /usr/local/lib/node_modules/corepack/dist/corepack.js /usr/local/bin/corepack \
    && corepack enable

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-autoloader --no-scripts

COPY package.json pnpm-lock.yaml pnpm-workspace.yaml .npmrc ./
RUN pnpm install --frozen-lockfile

COPY . .
RUN composer dump-autoload --no-dev --optimize \
    && pnpm run build \
    && rm -rf node_modules

# Runtime
FROM serversideup/php:8.5-fpm-nginx

ENV PHP_OPCACHE_ENABLE=1 \
    HEALTHCHECK_PATH=/up

COPY --chown=www-data:www-data --from=build /var/www/html /var/www/html

# Runs on every start of the web container, after serversideup's migrations
# (50-laravel-automations.sh). Both seeders only add missing rows, so content
# and skills that admins edited are never overwritten.
COPY --chmod=755 <<'EOF' /etc/entrypoint.d/60-seed-defaults.sh
#!/bin/sh
if [ "$AUTORUN_ENABLED" = "true" ] && [ "$SERVERSIDEUP_DEFAULT_COMMAND" = "true" ]; then
    php "$APP_BASE_DIR/artisan" db:seed --class=CmsSeeder --force --no-interaction
    php "$APP_BASE_DIR/artisan" db:seed --class=SkillSeeder --force --no-interaction
fi
EOF
