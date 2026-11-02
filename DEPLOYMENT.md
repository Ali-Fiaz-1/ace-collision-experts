# Deploying to Hostinger

## 1. Build locally, once, before every upload

```
npm install
npm run build          # writes public/build/* (gitignored — must be uploaded manually)
composer install --no-dev --optimize-autoloader
```

`composer install --no-dev` strips dev-only packages (Boost, Pail, Sail, PHPUnit,
Pint, Faker). Run it in a separate copy/clone of the project, not your working
copy, if you want to keep developing locally afterwards.

## 2. What to upload

Upload everything **except**:

```
node_modules/  tests/  .git/  .env  storage/logs/*  storage/framework/cache/data/*
storage/framework/sessions/*  storage/framework/views/*
```

Keep the `storage/app/public` folder contents (vehicle-independent uploads, if
any) and the whole `public/cars/` directory — that's where seeded vehicle
photos live and they're referenced directly, not through the storage disk.

`public/build/` **is** gitignored but **must** be uploaded — it's the compiled
CSS/JS from step 1.

## 3. Where it goes on the server

**Preferred:** in hPanel, point the domain's document root at the project's
`public/` folder (Websites → Manage → look for "Document root" / "Change PHP
Version" advanced settings — available on Business/Cloud plans; not always on
entry-level shared plans). Upload the whole project to a folder next to
`public_html` (e.g. `tempa-autos-app/`) and set the docroot to
`tempa-autos-app/public`.

**Fallback (no docroot control):** upload the whole project straight into
`public_html/`. The root `.htaccess` already added to this repo rewrites every
request into `public/` internally, so `public_html/public/index.php` still
handles it. This works but leaves `app/`, `vendor/`, etc. reachable by
filename if someone guesses a path with rewrite disabled — the preferred
option is safer. If you use the fallback, at minimum confirm
`public_html/.env` is not web-readable (it isn't, by default `.htaccess`
rules, but double check after upload).

## 4. Production `.env`

Create `.env` directly on the server (never upload your local one — it has
dev DB credentials and `APP_DEBUG=true`):

```
APP_NAME="Tempa Autos"
APP_ENV=production
APP_KEY=                      # fill in via `php artisan key:generate` on the server
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=<hostinger db name>
DB_USERNAME=<hostinger db user>
DB_PASSWORD=<hostinger db password>

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true

CACHE_STORE=database
QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=<hostinger smtp host, if you want the contact/inquiry flow to email out>
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=info@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

Create the MySQL database + user in hPanel → Databases first, then fill in
`DB_*` above. (The app currently never sends mail — `MAIL_MAILER=log` is fine
to leave as-is until you actually wire up notifications.)

## 5. Server-side setup (SSH, or Hostinger's "Run PHP script" if no SSH)

```
php artisan key:generate --force
php artisan storage:link
php artisan migrate --force
php artisan db:seed --force        # only if you want the demo admin/dealers/catalog — skip for a real launch
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Re-run `config:cache`/`route:cache`/`view:cache` after every future deploy
(and clear them with the `:clear` variants if something looks stale).

## 6. Permissions

`storage/` and `bootstrap/cache/` must be writable by the web server user:

```
chmod -R 775 storage bootstrap/cache
```

## 7. Smoke test after going live

- [ ] Home page loads over HTTPS, hero image + CSS/JS load (check
      `public/build/manifest.json` resolved correctly — a blank/unstyled page
      usually means `public/build/` didn't upload).
- [ ] `/inventory` lists vehicles and filters (e.g. `?make=BMW`) work — proves
      the DB migrated + seeded correctly.
- [ ] Vehicle images render — proves `public/cars/` uploaded.
- [ ] Submit the inquiry form on `/#inquiry` — proves DB writes work.
- [ ] Dealer/admin login works — proves sessions + `SESSION_DRIVER=database`
      are fine.
- [ ] `APP_DEBUG=false` — trigger a 404 and confirm you get Laravel's plain
      error page, not a stack trace.

## Notes specific to this app

- No queue workers or scheduled (`schedule:run`) commands are used anywhere
  in the codebase today, so you don't need a cron job or persistent worker
  process for anything to function.
- Vehicle photos are served straight from `public/cars/<Brand>/<Model>.jpg`
  (see `VehicleImage::disk === 'raw'`), not through Laravel's storage disk —
  just make sure that folder makes it into the upload.
