# Biblioteca Comunitaria API

API RESTful desarrollada con Laravel 12 para digitalizar el control de préstamos de una biblioteca comunitaria. Implementa autenticación stateless con JSON Web Tokens (JWT) usando [tymon/jwt-auth](https://github.com/tymondesigns/jwt-auth), protegiendo el catálogo de libros mediante middleware de autenticación.

## Requisitos

- PHP ^8.2
- Composer

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
touch database/database.sqlite
php artisan migrate
php artisan serve
```

La aplicación usa SQLite por defecto (`DB_CONNECTION=sqlite`). Si prefieres MySQL/PostgreSQL, ajusta las variables `DB_*` en `.env`.

## Autenticación

Todas las rutas protegidas requieren el header:

```
Authorization: Bearer <token>
```

El token se obtiene al registrarse (`/api/auth/register`) o iniciar sesión (`/api/auth/login`), y expira según `JWT_TTL` (minutos, default 60).

## Endpoints públicos

| Método | Ruta                | Descripción                          |
|--------|---------------------|---------------------------------------|
| POST   | `/api/auth/register`| Registrar nuevo usuario               |
| POST   | `/api/auth/login`   | Iniciar sesión y obtener token JWT    |
| POST   | `/api/auth/logout`  | Cerrar sesión e invalidar token *(requiere token)* |
| GET    | `/api/auth/me`      | Obtener perfil del usuario autenticado *(requiere token)* |

## Endpoints protegidos

Todos requieren `Authorization: Bearer <token>`.

| Método      | Ruta              | Descripción                     |
|-------------|-------------------|----------------------------------|
| GET         | `/api/books`      | Listar todos los libros          |
| GET         | `/api/books/{id}` | Obtener un libro específico      |
| POST        | `/api/books`      | Crear un nuevo libro             |
| PUT/PATCH   | `/api/books/{id}` | Actualizar información de un libro |
| DELETE      | `/api/books/{id}` | Eliminar un libro del catálogo   |

## Ejemplos de uso

### Registro

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Ana Bibliotecaria","email":"ana@biblioteca.test","password":"password123","password_confirmation":"password123"}'
```

### Login

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"ana@biblioteca.test","password":"password123"}'
```

### Crear un libro

```bash
curl -X POST http://localhost:8000/api/books \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" \
  -d '{"title":"Cien años de soledad","author":"Gabriel García Márquez","isbn":"978-0307474728","published_year":1967}'
```

## Seguridad implementada

- Contraseñas cifradas con bcrypt (`Hash::make`, cast `hashed` en el modelo `User`).
- Autenticación stateless mediante JWT (guard `api`, driver `jwt`).
- Middleware `auth:api` en todas las rutas protegidas.
- Rate limiting (`throttle:6,1`) en `register` y `login` para mitigar fuerza bruta.
- Manejo centralizado de excepciones JWT (`TokenExpiredException`, `TokenInvalidException`, `JWTException`) devolviendo respuestas JSON 401 consistentes.
- `JWT_SECRET` fuera del control de versiones (`.env` ignorado por Git).

## Estructura relevante

- `app/Models/User.php` — implementa `Tymon\JWTAuth\Contracts\JWTSubject`.
- `app/Models/Book.php` — modelo del catálogo de libros.
- `app/Http/Controllers/AuthController.php` — registro, login, logout, perfil.
- `app/Http/Controllers/BookController.php` — CRUD de libros.
- `app/Http/Requests/` — validación de entrada (`Auth/`, `Book/`).
- `routes/api.php` — definición de rutas públicas y protegidas.
- `config/jwt.php` — configuración del paquete jwt-auth.
