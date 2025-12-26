# VentasFix - Microservicio de Manejo de Carro de Compra 🚀

**Resumen:** Backend para administrar Usuarios, Productos y Clientes con Backoffice (vistas web) y API protegida por JWT. Implementado con **Laravel 10** y PHP ^8.1.

## Descripción

Proyecto académico de VentasFix para modernizar ventas online. Proporciona:

-   CRUD de **Usuarios**, **Productos**, **Clientes**.
-   API REST protegida con **JWT** (stateless) y middleware `jwt`.

## Relevante (decisiones e implementaciones)

-   Autenticación API: JWT mediante `firebase/php-jwt` (`app/Http/Controllers/Api/AuthController.php`).
-   Validaciones centralizadas en `FormRequest` (ej.: `StoreProductosRequest`, `UpdateProductosRequest`, `StoreUserRequest`).
-   RUT validado con regla personalizada `App\Rules\RutVerifier`.
-   **Precios**: se almacenan como enteros (`integer`) — no se usan decimales.
-   **Imágenes**: subida solo por formularios web (`storage/app/public/productos`). La API no acepta imágenes.
-   `stock_bajo` y `stock_alto` se inicializan copiando `stock_actual`.

## Inicio

```bash
composer install
cp .env.example .env
# ajustar DB y JWT_SECRET en .env
php artisan key:generate
php artisan migrate
php artisan db:seed    # opcional
php artisan storage:link
php artisan serve --port=8000
```

## Rutas y uso principal (Web & API)

### Rutas Web

-   `GET /` → Home (ruta `home`) - accesible públicamente
-   `GET /login` → Formulario de login (ruta `login`)
-   `POST /login` → Envío de credenciales (ruta `login.submit`)
-   `GET /register` → Formulario de registro (ruta `register`)
-   `POST /register` → Envío de registro (ruta `register.submit`)

Rutas protegidas (requieren sesión / JWT middleware en algunas):

-   `POST /logout` → Cerrar sesión (ruta `logout`)
-   `GET /dashboard` → Dashboard web (ruta `dashboard`)
-   `Resource: /usuarios` → `index`, `create`, `store`, `show`, `edit`, `update`, `destroy` (UserController)
-   `Resource: /productos` → `index`, `create`, `store`, `show`, `edit`, `update`, `destroy` (ProductoController)
-   `Resource: /clientes` → `index`, `create`, `store`, `show`, `edit`, `update`, `destroy` (ClienteController)

> Nota: los formularios web soportan subida de imágenes para productos (campo `imagen_producto`).

### Rutas API

-   `POST /api/login` → {email, password} → devuelve token JWT (AuthController@login)
-   `POST /api/register` → Registro vía API (AuthController@register)

Rutas protegidas por middleware `jwt` (usar header `Authorization: Bearer <token>`):

-   `GET /api/me` → Retorna datos del usuario autenticado
-   `GET /api/dashboard` → Conteos (productos, clientes; usuarios solo si admin)

API Resource: `usuarios`, `productos`, `clientes` (generan endpoints RESTful):

-   `GET /api/<resource>` → index (listar)
-   `POST /api/<resource>` → store (crear)
-   `GET /api/<resource>/{id}` → show (detalle)
-   `PUT|PATCH /api/<resource>/{id}` → update (actualizar)
-   `DELETE /api/<resource>/{id}` → destroy (eliminar)

#### Ejemplo: crear producto por API (sin imagen)

```bash
curl -X POST http://localhost:8000/api/productos \
  -H "Authorization: Bearer <TOKEN>" \
  -H "Content-Type: application/json" \
  -d '{"sku":"PROD-1001","nombre":"Camiseta Deportiva","descripcion_corta":"Camiseta ligera","descripcion_larga":"Camiseta deportiva de alta calidad","precio_venta":19990,"stock_actual":120,"stock_minimo":10}'
```

> **Nota:** la API **no** acepta `imagen_producto` — las imágenes se suben únicamente desde la interfaz web.
