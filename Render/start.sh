#!/bin/sh
# Actividad 10 · Se ejecuta cada vez que arranca el contenedor en Render.
# El plan gratuito no deja abrir una terminal en el servidor, así que las
# migraciones se lanzan aquí (y no con un migrate.php accesible desde la web).
set -e

# Crea o actualiza las tablas (--force: en producción Laravel pide confirmación)
php artisan migrate --force

# Crea el administrador si no existe (no usa Faker, que no está en producción)
php artisan db:seed --class=AdminSeeder --force

# Arranca Laravel en el puerto que indica Render
exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
