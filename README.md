# Tokio · Actividades de Laravel (DWES, 2º DAW)

Proyecto **Tokio**: tienda de productos japoneses (ropa, comida, zapatillas y otros) con el que se han hecho las actividades del curso de Laravel.

## Enlaces

| Qué | Enlace |
|---|---|
| Web desplegada (Render) | https://tokio-laravel.onrender.com |
| API desplegada | https://tokio-laravel.onrender.com/api/products |
| Repositorio | https://github.com/evaprofe/actividades-laravel |
| Apuntes del curso | https://evaprofe.github.io/CURSO_DWES_2627/ |

> La web de Render usa el plan gratuito: si lleva un rato sin visitas, la primera carga tarda alrededor de un minuto.

## Páginas en local (http://localhost:8080)

| Página | URL | Actividad |
|---|---|---|
| Inicio | http://localhost:8080/ | T2 · T3 |
| Productos (tarjetas `<x-card>`) | http://localhost:8080/services | T3 |
| Contacto | http://localhost:8080/contact | T2 · T3 |
| Empleados por id | http://localhost:8080/employees/by-id | T4 · T5 |
| Empleados por apellido | http://localhost:8080/employees/by-lastname | T5 |
| Apellidos que empiezan por A | http://localhost:8080/employees/filter-letter | T5 |
| Nacidos en 1990 | http://localhost:8080/employees/filter-year | T5 |
| Crear empleado de prueba | http://localhost:8080/crear-empleado | T5 |
| Gestión de productos (CRUD) | http://localhost:8080/product | T6 · T7 · T11 |
| Nuevo producto (solo admin) | http://localhost:8080/product/create | T6 · T11 |
| Login | http://localhost:8080/login | T11 |
| Registro | http://localhost:8080/register | T11 |
| Panel de usuario | http://localhost:8080/dashboard | T11 |
| API de productos | http://localhost:8080/api/products | T8 |

Las peticiones de la API se pueden probar con `src/products.rest` (extensión REST Client de VS Code).

## Actividades

| Actividad | Contenido | Commit |
|---|---|---|
| T2 | Vistas home, about y contact con `Route::view` | `63e5167` |
| T3 | Layout, partials y componente `<x-card>` | `e7b45a6` |
| T4 · T5 | Migraciones, modelo `Employee`, controlador y 4 listados | `e7b45a6` |
| T6 | CRUD de productos con `Route::resource` | `6257d78` |
| T7 | Validaciones con Form Request y mensajes flash | `2045cd2` |
| T9 | Factory y seeder de empleados (Faker es_ES) | `3e8963a` |
| T11 | Login con Breeze, rol admin y middleware `EsAdmin` | `37655db` |
| T8 | API REST de productos (`Api\ProductController`, `ProductResource`) | `31d6feb` |
| T10 | Despliegue en Render (`Render/Dockerfile`, `Render/start.sh`) | `31d6feb` |

## Usuarios de prueba (entorno local)

| Rol | Email | Contraseña |
|---|---|---|
| Administrador | admin@tokio.test | admin1234 |
| Usuario | test@example.com | password |

## Arrancar el proyecto en local

```bash
docker compose up -d
docker compose exec php composer install
docker compose exec php php artisan migrate --seed
```

- Entorno Docker del apartado 2.2 de los apuntes: PHP 8.3-FPM con Xdebug, Nginx en el puerto 8080 y MySQL 8.0 en el 3306.
- El código de Laravel está en `src/`.

## Despliegue en Render

- Servicio web Docker con `./Render/Dockerfile`. `start.sh` ejecuta las migraciones y el `AdminSeeder` y arranca la aplicación.
- Base de datos PostgreSQL gratuita de Render.
- Las variables de entorno (`APP_KEY`, `DB_URL`, etc.) se configuran en el panel de Render y no se suben al repositorio.
- Después de cada push: Render → tokio-laravel → **Manual Deploy → Deploy latest commit**.

---
Actividades basadas en los apuntes de DWES (autoría original de los temas: J. Beteta).
