# edoratz.com

The Edora Group website: one page for each Edora company, enquiries through WhatsApp, and an admin panel.
The full specification is in [docs/SRS.md](docs/SRS.md).

## Requirements

- PHP 8.4 and Composer
- Node.js 22 or newer
- MySQL 8 in production; SQLite is enough on your own computer

## Set up

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
# Fill in ADMIN_EMAIL and ADMIN_PASSWORD in .env, then:
php artisan migrate --seed
php artisan storage:link   # makes uploaded photos visible on the site
npm install
npm run build
```

## Run

```bash
php artisan serve     # http://localhost:8000
npm run dev           # in a second terminal, reloads the page as you edit
```

The admin panel is at `/admin`. `php artisan db:seed` creates the first super admin from the `ADMIN_` values in
`.env`. Running it again only adds missing content; it never overwrites edits or an existing password.

## Test

```bash
php artisan test
```

## Where things are

| What | Where |
| --- | --- |
| Phone numbers, WhatsApp number, address | `config/edora.php` |
| Starting companies, services and page text | `database/seeders/` |
| English and Kiswahili text | `lang/en/site.php`, `lang/sw/site.php` |
| Header, footer, logo, WhatsApp button | `resources/views/components/site/` |
| Brand colours and font | `resources/css/app.css` |
| Admin panel | `app/Providers/Filament/AdminPanelProvider.php` |
