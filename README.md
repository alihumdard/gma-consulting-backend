# GMA Consulting — API (Laravel 11)

REST JSON API for the GMA Consulting website and admin panel, under `/api/v1`.
Frontend: [gma-consulting](https://github.com/alihumdard/gma-consulting).

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
# create the MySQL database `gma_consulting`, then:
php artisan migrate --seed       # set ADMIN_EMAIL / ADMIN_PASSWORD first
php artisan storage:link
php artisan serve --port=8020
```

## Endpoints so far

| Method | Endpoint | Notes |
| --- | --- | --- |
| GET | `/api/v1/settings?lang=fr\|en` | Public site settings |
| POST | `/api/v1/admin/login` | Returns a Sanctum token (5 tries per minute) |
| POST | `/api/v1/admin/logout` | Token required |
| GET | `/api/v1/admin/me` | Token required |

## Conventions

- Text fields are JSON `{"fr": "…", "en": "…"}` via `spatie/laravel-translatable`; French is the fallback.
- Quote attachments go on the private `local` disk; images on the `public` disk.
- After each admin save, call `POST {FRONTEND_URL}/api/revalidate` with `REVALIDATE_SECRET`.
