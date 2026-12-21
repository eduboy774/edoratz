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

PHP often accepts uploads of only 2 MB. To test the Academy form with a CV of up to 5 MB, start the site with
`PHP_INI_SCAN_DIR=":$PWD/public" php artisan serve`. On cPanel, `public/.user.ini` does this.

Staff emails about new enquiries go to every super admin and to the managers of that company. They wait in a queue:
send them with `php artisan queue:work`, or with `php artisan schedule:run` from cron every minute on the server.
With `MAIL_MAILER=log` they are written to `storage/logs/laravel.log` instead of being sent.

The admin panel is at `/admin`. `php artisan db:seed` creates the first super admin from the `ADMIN_` values in
`.env`. Running it again only adds missing content; it never overwrites edits or an existing password.

## Staff

A super admin invites people under **Staff**. They get an email with a link, valid for 24 hours, to choose a password.

| Role | Can do |
| --- | --- |
| Super admin | Everything, including staff, settings and the activity log |
| Editor | Companies, services, pages, questions, photos and Academy programs |
| Company manager | Enquiries of their own companies only |
| Academy officer | Academy applications only, with their CVs |

Anyone can switch on two-step sign-in with an authenticator app in their profile. Super admins should. If someone loses
their phone and recovery codes, another super admin can turn it off for them under **Staff**.

## Put it online (cPanel)

You need a cPanel account with PHP 8.4, MySQL 8 (or MariaDB), SSH or the cPanel Terminal, and Composer.

1. **On your computer**, run `npm ci && npm run build`. `public/build` is not in Git, so it is uploaded in step 4.
2. **In cPanel:**
   - **MultiPHP Manager:** choose PHP 8.4 for the domain. Switch on the extensions `intl`, `gd`, `zip`, `exif`, `fileinfo` and `pdo_mysql`.
   - **MySQL Databases:** create a database and a user with all privileges on it.
   - **Email Accounts:** create the address the site sends from.
   - **Domains:** set the document root of edoratz.com to `edoratz/public`. Only the `public` folder may be reachable from the web.
   - **SSL/TLS Status:** run AutoSSL, so https://edoratz.com works before you continue.
3. **In the Terminal**, in your home folder (not in `public_html`):

   ```bash
   git clone <repository address> edoratz
   cd edoratz
   composer install --no-dev --optimize-autoloader
   cp .env.example .env
   php artisan key:generate
   ```

4. Upload your local `public/build` folder into `edoratz/public`.
5. Edit `.env`:

   ```ini
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://edoratz.com
   LOG_STACK=daily
   LOG_LEVEL=warning

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_DATABASE=...
   DB_USERNAME=...
   DB_PASSWORD="..."

   SESSION_SECURE_COOKIE=true

   MAIL_MAILER=smtp
   MAIL_SCHEME=smtps
   MAIL_HOST=mail.edoratz.com
   MAIL_PORT=465
   MAIL_USERNAME=...
   MAIL_PASSWORD="..."
   MAIL_FROM_ADDRESS=...

   ADMIN_EMAIL=...
   ADMIN_PASSWORD="..."
   BACKUP_ARCHIVE_PASSWORD="..."
   ```

6. Create the tables, starting content and first super admin:

   ```bash
   php artisan migrate --seed --force
   php artisan storage:link
   php artisan optimize
   ```

   Then empty `ADMIN_PASSWORD` in `.env` and run `php artisan optimize` again.
7. **Cron Jobs:** add this, every minute. It sends emails, makes backups and clears old activity.

   ```
   * * * * * cd ~/edoratz && php artisan schedule:run >> /dev/null 2>&1
   ```

   If `php -v` in the Terminal is not 8.4, use the full path, for example `/opt/cpanel/ea-php84/root/usr/bin/php`.
8. Run `php artisan backup:run` once to check that backups work on this server.

**Check after launch:** every page opens, http:// and www go to https://edoratz.com, a test enquiry arrives by email, a
test application saves its CV, and signing in works. Replace every `[TBC]` first, and have the privacy policy approved.
Then add https://edoratz.com/sitemap.xml in Google Search Console.

### Update the site

Build on your computer first (`npm run build`), then on the server:

```bash
php artisan down
git pull
composer install --no-dev --optimize-autoloader
# upload public/build again
php artisan migrate --force
php artisan optimize
php artisan up
```

### Backups

Every night at 02:00 the database, photos and CVs are saved in `storage/app/backups/edoratz` and kept for 14 days.
Super admins get an email if a backup fails or is missing.

These files are on the same server as the site, so **download one regularly and keep it somewhere else**. Also keep a copy
of `.env` in a safe place: a backup cannot be opened without `BACKUP_ARCHIVE_PASSWORD`, and two-step sign-in needs the
same `APP_KEY`.

To restore: unzip the file with the password (7-Zip or Keka), import `db-dumps/*.sql` in phpMyAdmin, and copy `public`
and `cvs` back into `storage/app`.

### Old enquiries

When there are enquiries more than 24 months old, super admins see **Delete old enquiries** on the Enquiries screen.
Nothing is deleted automatically.

## Test

```bash
php artisan test
```

## Where things are

| What | Where |
| --- | --- |
| Phone numbers, WhatsApp number, address, social links | Admin panel, **Settings** |
| Starting companies, services and page text | `database/seeders/` |
| English and Kiswahili text | `lang/en/site.php`, `lang/sw/site.php` |
| Header, footer, logo, WhatsApp button | `resources/views/components/site/` |
| Brand colours and font | `resources/css/app.css` |
| Admin panel | `app/Filament/`, `app/Providers/Filament/AdminPanelProvider.php` |
| Who may do what | `app/Policies/` |
| Search engine text and share image | Admin panel, on each page and company. The general image is `public/share.jpg` |
| sitemap.xml, robots.txt | `app/Http/Controllers/SitemapController.php` |
| Backups | `config/backup.php`, times in `routes/console.php` |
