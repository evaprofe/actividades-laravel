# Actividad 10 · Imagen para desplegar Tokio en Render
# Se construye desde la raíz del repositorio (contexto ".") con: Dockerfile Path = ./Render/Dockerfile

# ---------- 1) Compilar el CSS y el JS de Breeze con Node ----------
FROM node:22-alpine AS assets
WORKDIR /app
COPY src/package*.json ./
RUN npm install
COPY src/ ./
RUN npm run build

# ---------- 2) Imagen final con PHP ----------
FROM php:8.3-cli

# Extensiones: pdo_pgsql para la base de datos PostgreSQL de Render (pdo_mysql por si usas MySQL)
RUN apt-get update && apt-get install -y git unzip libzip-dev libpq-dev \
    && docker-php-ext-install pdo_pgsql pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Código de Laravel (carpeta src del repositorio) y los archivos compilados por Node
COPY src/ ./
COPY --from=assets /app/public/build ./public/build

# Dependencias de PHP sin las de desarrollo (sin Xdebug, sin Faker…)
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Script de arranque: migraciones + administrador + servidor
COPY Render/start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

# Render indica el puerto en la variable PORT (por defecto 10000)
EXPOSE 10000
CMD ["start.sh"]
