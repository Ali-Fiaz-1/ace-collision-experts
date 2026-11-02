# Ace Collision Experts

Website and admin panel for Ace Collision Experts, an auto body and collision repair shop.
Laravel 13, Blade, Tailwind, Alpine, GSAP + Lenis animations, Breeze authentication, Google Reviews widget.

## Requirements

- PHP 8.3+ (pdo_sqlite, mbstring, openssl, fileinfo)
- Composer
- Node.js 20+

## Run locally

```bash
composer install
copy .env.example .env          # macOS/Linux: cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

Open http://127.0.0.1:8000. For live CSS/JS reloading, run `npm run dev` in a second terminal.

The default database is SQLite (`database/database.sqlite`). To use MySQL, set `DB_CONNECTION=mysql`
and the `DB_*` values in `.env`.

## Admin login (from the seeder)

`admin@acecollisionexperts.com` / `password`. Change it after first login.

## Tests

```bash
php artisan test
```

## Deployment

See [DEPLOYMENT.md](DEPLOYMENT.md) for the Hostinger steps.

## Notes

- The local `.env` used to point at a MySQL database named `tampa_auto_broker` (copied from another
  project), which did not exist. Local development now uses SQLite, matching `.env.example`.
- `ACE -assets/` (if present) holds source photos and video for content work and is not needed to run the site.
