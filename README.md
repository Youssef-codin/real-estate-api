# Real Estate API

Laravel 13 REST API with Sanctum auth and SQLite.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

API runs at `http://localhost:8000/api`.
Swagger docs at `http://localhost:8000/docs/api`.

## Architecture

```text
Controller → Service → Model
```

- **Controllers** (`app/Http/Controllers/Api`) — HTTP only, thin
- **Services** (`app/Services`) — business logic
- **FormRequests** (`app/Http/Requests`) — validation
- **ApiResponse** (`app/Http/Responses`) — standard JSON format
- **AppException** (`app/Exceptions`) — throw for errors, global handler catches them

## Auth Endpoints

| Method | Route           | Auth |
|--------|-----------------|------|
| POST   | `/api/register` | ❌   |
| POST   | `/api/login`    | ❌   |
| GET    | `/api/me`       | ✅   |
| POST   | `/api/logout`   | ✅   |

Send auth header: `Authorization: Bearer {token}`

Tokens expire after 7 days (configured in `config/sanctum.php`). No refresh tokens — just log in again.

## Response Format

```json
{ "success": true, "message": "...", "data": {...} }
{ "success": false, "message": "...", "errors": {...} }
```

## Throwing Errors

```php
throw new AppException('Not found', 404);
```

Global handler in `bootstrap/app.php` formats it automatically.

## Adding a New Module

1. `php artisan make:model Foo -m` (model + migration)
2. `php artisan make:request Foo/StoreFooRequest`
3. Create `app/Services/FooService.php`
4. `php artisan make:controller Api/FooController`
5. Add routes in `routes/api.php`

Keep controllers thin, logic in services.

## Useful Commands

```bash
php artisan route:list        # see all routes
php artisan migrate:fresh     # reset db
php artisan optimize:clear    # clear caches
./vendor/bin/pint             # format code
./vendor/bin/phpstan analyse  # check for issues
```

## Logs

Logs print to terminal (`LOG_CHANNEL=stderr` in `.env`) and to `storage/logs/laravel.log`.

## Git

Branch from `main`, commit clearly, open PR.

```text
feat: add property listings
fix: price validation
```
