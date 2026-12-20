# edoratz.com - Edora Group website

The full specification is in docs/SRS.md. Follow it; requirement IDs (FR-xx, AD-xx, NF-xx) are referenced in commits.

## Stack

Laravel 13, PHP 8.4, Blade + Tailwind 4 + Alpine.js, Filament 5 admin, MySQL 8 (SQLite locally and in tests), Pest, Vite.

These versions replace the ones in SRS section 10: Laravel 11 stopped getting security fixes in March 2026, PHP 8.2 stops at the end of December 2026, and the current Spatie packages need Laravel 12 or newer.

Filament has no official translation plugin after version 3, so admin forms need separate English and Kiswahili inputs for translatable fields.

## Rules

- Server-rendered Blade pages, no SPA. Content must be readable without JavaScript.
- Brand colours are Tailwind tokens in resources/css/app.css: navy, navy-light, cyan, teal, amber, page. Font Poppins.
- All visitor-facing text through translation files or translatable fields (en, sw).
- Never invent prices, statistics or package details; use [TBC] placeholders.
- WhatsApp default number 255766577780. Build links with App\Support\WhatsApp.
- Contact details are in App\Settings\SiteSettings, edited at /admin/settings. Do not use `@var array<...>` docblocks there: the settings package reads them as casts and fails.
- Write Pest tests for every form and every admin permission.
- Run `php artisan test` and `npm run build` before saying a phase is done.

## Phases (SRS section 11.2)

- [x] 1. Setup: base layout, languages, admin sign-in page
- [x] 2. Data and seed: hero, share and gallery images use medialibrary collections on Company and Page, so there is no hero_image column
- [x] 3. Public pages: `*stars*` around words in a page title make them amber
- [x] 4. Forms: spam protection is shared in app/Http/Requests/PublicFormRequest.php. CVs are on the private `cvs` disk (storage/app/cvs): the admin download (phase 5) and the backups (phase 6) must use it
- [x] 5. Admin panel: every screen needs a policy (strict authorization), translated fields use app/Filament/Support/Translated.php, and the staff change log never holds visitors' personal details
- [x] 6. Polish and launch: titles, share images and schema.org are in resources/views/components/seo.blade.php. A page passes its model as `owner` to x-layout. Statistics load only in production
